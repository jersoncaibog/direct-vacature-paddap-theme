<?php

/**
 * Featured-first ordering for job queries.
 *
 * When a query sets the custom `sp_featured_first` flag, LEFT JOIN the
 * `uitgelicht` ACF meta and sort it DESC so featured jobs (value "1") bubble to
 * the top, then the query's existing ORDER BY (date DESC) applies. Posts without
 * the meta sort last (MySQL puts NULL after 0 under DESC). One meta row per post,
 * so the JOIN never duplicates results.
 */
add_filter('posts_clauses', function (array $clauses, WP_Query $q): array {
    if (!$q->get('sp_featured_first')) return $clauses;

    global $wpdb;
    if (strpos($clauses['join'], 'sp_feat') === false) {
        $clauses['join'] .= " LEFT JOIN {$wpdb->postmeta} sp_feat"
            . " ON ({$wpdb->posts}.ID = sp_feat.post_id AND sp_feat.meta_key = 'uitgelicht')";
    }

    $featured_order = 'CAST(sp_feat.meta_value AS UNSIGNED) DESC';
    $clauses['orderby'] = $clauses['orderby']
        ? $featured_order . ', ' . $clauses['orderby']
        : $featured_order;

    return $clauses;
}, 10, 2);

/**
 * Name of the first assigned term in a taxonomy, or '' if none.
 */
function pd_first_term_name(int $post_id, string $taxonomy): string {
    $terms = get_the_terms($post_id, $taxonomy);
    if (empty($terms) || is_wp_error($terms)) return '';
    return $terms[0]->name;
}

/**
 * Build the args array a single job card needs, given its post ID.
 * Used by both the SSR template and the REST endpoint so card output stays in sync.
 */
function pd_job_card_data(int $post_id): array {
    $loc_raw      = get_field('location', $post_id);
    $loc_is_array = is_array($loc_raw);
    // Cards display the short "city" field only; the google-map "location" field is
    // kept solely for its coordinates (distance filtering — see pd_rest_filter_jobs)
    // and the travel-time module. No fallback — blank city means no location shown.
    $location_str = (string) get_field('city', $post_id);

    // Job CPT was registered with supports => [], so the native post_excerpt
    // and post_content are empty in production — editors only fill the ACF
    // "Excerpt" field. Read ACF first, fall back to native (which the seed
    // populates so local dev keeps working).
    $raw_excerpt = (string) get_field('excerpt', $post_id);
    if ($raw_excerpt === '') {
        $raw_excerpt = (string) get_post_field('post_excerpt', $post_id);
    }
    if ($raw_excerpt === '') {
        $raw_excerpt = wp_strip_all_tags((string) get_post_field('post_content', $post_id));
    }

    return [
        'id'            => $post_id,
        'title'         => get_field('title', $post_id) ?: get_the_title($post_id),
        'excerpt'       => wp_trim_words($raw_excerpt, 20, '...'),
        'location'      => $location_str,
        'lat'           => $loc_is_array ? ($loc_raw['lat'] ?? null) : null,
        'lng'           => $loc_is_array ? ($loc_raw['lng'] ?? null) : null,
        'hours'         => pd_first_term_name($post_id, 'uren'),
        'dienstverband' => pd_first_term_name($post_id, 'dienstverband'),
        'salary'        => get_field('salary', $post_id),
        'uitgelicht'    => (bool) get_field('uitgelicht', $post_id),
        'url'           => get_permalink($post_id),
    ];
}

add_action('rest_api_init', function () {
    register_rest_route('pd/v1', '/jobs', [
        'methods'             => 'GET',
        'callback'            => 'pd_rest_filter_jobs',
        'permission_callback' => '__return_true',
        'args'                => [
            'keyword'          => ['sanitize_callback' => 'sanitize_text_field'],
            'dienstverband'    => ['sanitize_callback' => 'sanitize_text_field'],
            'salary'           => ['sanitize_callback' => 'sanitize_text_field'],
            'sector'           => ['sanitize_callback' => 'sanitize_text_field'],
            'offset'           => ['sanitize_callback' => 'absint'],
            'per_page'         => ['sanitize_callback' => 'absint'],
            'lat'              => ['sanitize_callback' => fn($v) => (float) $v],
            'lng'              => ['sanitize_callback' => fn($v) => (float) $v],
            'radius_km'        => ['sanitize_callback' => fn($v) => (float) $v],
            'location'         => ['sanitize_callback' => 'sanitize_text_field'],
            'variant'          => ['sanitize_callback' => 'sanitize_text_field'],
        ],
    ]);
});

/**
 * Geocode an address string to lat/lng via Google's Geocoding API.
 * Cached for 1 hour to avoid hammering the API for repeated identical searches.
 */
function pd_geocode_address(string $address): ?array {
    if ($address === '') return null;

    $key = function_exists('pd_google_maps_api_key') ? pd_google_maps_api_key() : '';
    if ($key === '') return null;

    // v2 cache key — schema changed to include viewport, bump to invalidate old entries
    $cache_key = 'pd_geo2_' . md5(strtolower(trim($address)));
    $cached    = get_transient($cache_key);
    if ($cached !== false) return $cached ?: null;

    $url = 'https://maps.googleapis.com/maps/api/geocode/json?' . http_build_query([
        'address' => $address,
        'region'  => 'nl',
        'key'     => $key,
    ]);
    $res = wp_remote_get($url, ['timeout' => 5]);
    if (is_wp_error($res)) return null;

    $body = json_decode(wp_remote_retrieve_body($res), true);
    if (empty($body['results'][0]['geometry']['location'])) {
        set_transient($cache_key, 0, HOUR_IN_SECONDS); // negative cache
        return null;
    }
    $geo = $body['results'][0]['geometry'];
    $loc = $geo['location'];

    $viewport = null;
    if (!empty($geo['viewport']['southwest']) && !empty($geo['viewport']['northeast'])) {
        $viewport = [
            'sw_lat' => (float) $geo['viewport']['southwest']['lat'],
            'sw_lng' => (float) $geo['viewport']['southwest']['lng'],
            'ne_lat' => (float) $geo['viewport']['northeast']['lat'],
            'ne_lng' => (float) $geo['viewport']['northeast']['lng'],
        ];
    }

    $out = [
        'lat'      => (float) $loc['lat'],
        'lng'      => (float) $loc['lng'],
        'viewport' => $viewport,
    ];
    set_transient($cache_key, $out, HOUR_IN_SECONDS);
    return $out;
}

/**
 * Parse the lower-bound monthly figure out of a free-text salary string.
 * e.g. "€3.000 – €3.800 per maand" → 3000. Returns null when no number found.
 */
function pd_parse_salary_low(string $salary): ?int {
    if ($salary === '') return null;
    $clean = str_replace(['.', ','], '', $salary); // drop thousands separators
    if (!preg_match('/\d+/', $clean, $m)) return null;
    return (int) $m[0];
}

/**
 * True when a job's salary falls within the [min, max] filter range.
 * $range is "min-max" (e.g. "2500-3500") or open-ended "5000-".
 */
function pd_salary_in_range(string $salary, string $range): bool {
    [$min, $max] = array_pad(explode('-', $range, 2), 2, '');
    $min = $min !== '' ? (int) $min : 0;
    $max = $max !== '' ? (int) $max : PHP_INT_MAX;
    $low = pd_parse_salary_low($salary);
    if ($low === null) return false;
    return $low >= $min && $low <= $max;
}

/**
 * Great-circle distance between two lat/lng points, in kilometres.
 */
function pd_haversine_km(float $lat1, float $lng1, float $lat2, float $lng2): float {
    $earthR = 6371.0; // km
    $dLat = deg2rad($lat2 - $lat1);
    $dLng = deg2rad($lng2 - $lng1);
    $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;
    return $earthR * 2 * atan2(sqrt($a), sqrt(1 - $a));
}

function pd_rest_filter_jobs(WP_REST_Request $request): WP_REST_Response {
    $keyword          = (string) $request->get_param('keyword');
    $dienstverband    = (string) $request->get_param('dienstverband');
    $salary_range     = (string) $request->get_param('salary');
    $sector           = (string) $request->get_param('sector');
    $variant          = (string) $request->get_param('variant');
    $offset           = max(0, (int) $request->get_param('offset'));
    $per_page  = (int) $request->get_param('per_page');
    if ($per_page <= 0) $per_page = 9;
    $per_page  = min($per_page, 50);

    $lat       = (float) $request->get_param('lat');
    $lng       = (float) $request->get_param('lng');
    $radius_km = (float) $request->get_param('radius_km');

    // Fallback: if the client only sent a raw text "location" (user typed without
    // picking a suggestion), geocode it server-side to lat/lng.
    if (($lat === 0.0 || $lng === 0.0) && $radius_km > 0) {
        $location_text = (string) $request->get_param('location');
        if ($location_text !== '') {
            $geo = pd_geocode_address($location_text);
            if ($geo) {
                $lat = $geo['lat'];
                $lng = $geo['lng'];
            }
        }
    }

    $use_location = ($lat !== 0.0 && $lng !== 0.0 && $radius_km > 0);
    $use_salary   = ($salary_range !== '');

    // Location (Haversine) and salary (free-text parse) filters can't run in
    // SQL, so they require loading every match into PHP, filtering, then
    // paginating the filtered set. Other filters use WP_Query's LIMIT/OFFSET.
    $needs_php = $use_location || $use_salary;

    $args = [
        'post_type'        => 'job',
        'post_status'      => 'publish',
        'orderby'          => 'date',
        'order'            => 'DESC',
        'sp_featured_first' => true, // custom flag → posts_clauses puts uitgelicht jobs on top
    ];

    if ($needs_php) {
        $args['posts_per_page'] = -1;
    } else {
        $args['posts_per_page'] = $per_page;
        $args['offset']         = $offset;
    }

    if ($keyword) {
        $args['s'] = $keyword;
    }

    $tax_query = [];
    if ($dienstverband)   $tax_query[] = ['taxonomy' => 'dienstverband',    'field' => 'slug', 'terms' => $dienstverband];
    if ($sector)          $tax_query[] = ['taxonomy' => 'sector',           'field' => 'slug', 'terms' => $sector];
    if ($tax_query) {
        $args['tax_query'] = array_merge(['relation' => 'AND'], $tax_query);
    }

    $query = new WP_Query($args);
    $cards = [];

    if ($needs_php) {
        // Build the matching set in PHP (Haversine radius and/or salary range),
        // sort by distance when a location is active, then paginate.
        $within = [];
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $post_id = get_the_ID();

                $distance = 0.0;
                if ($use_location) {
                    $loc_raw = get_field('location', $post_id);
                    $job_lat = is_array($loc_raw) ? (float) ($loc_raw['lat'] ?? 0) : 0.0;
                    $job_lng = is_array($loc_raw) ? (float) ($loc_raw['lng'] ?? 0) : 0.0;
                    if ($job_lat === 0.0 && $job_lng === 0.0) continue;

                    $distance = pd_haversine_km($lat, $lng, $job_lat, $job_lng);
                    if ($distance > $radius_km) continue;
                }

                if ($use_salary) {
                    $job_salary = (string) get_field('salary', $post_id);
                    if (!pd_salary_in_range($job_salary, $salary_range)) continue;
                }

                $within[] = [
                    'post_id'  => $post_id,
                    'distance' => $distance,
                    'featured' => (bool) get_field('uitgelicht', $post_id),
                ];
            }
            wp_reset_postdata();
        }

        // Featured jobs first; then by distance when a location filter is active
        // (otherwise ties keep the query's date-DESC order — usort is stable on PHP 8+).
        usort($within, function ($a, $b) use ($use_location) {
            if ($a['featured'] !== $b['featured']) {
                return $b['featured'] <=> $a['featured'];
            }
            return $use_location ? ($a['distance'] <=> $b['distance']) : 0;
        });

        $total = count($within);
        $page  = array_slice($within, $offset, $per_page);
        foreach ($page as $row) {
            ob_start();
            pd_job_card(array_merge(pd_job_card_data($row['post_id']), ['variant' => $variant]));
            $cards[] = ob_get_clean();
        }
    } else {
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                ob_start();
                pd_job_card(array_merge(pd_job_card_data(get_the_ID()), ['variant' => $variant]));
                $cards[] = ob_get_clean();
            }
            wp_reset_postdata();
        }
        $total = (int) $query->found_posts;
    }

    return new WP_REST_Response([
        'cards'    => $cards,
        'total'    => $total,
        'offset'   => $offset,
        'per_page' => $per_page,
        'has_more' => ($offset + count($cards)) < $total,
    ]);
}
