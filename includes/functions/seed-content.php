<?php

/* ─────────────────────────────────────────────────────────────────────────
   Content seeder — callable function + Tools admin page.
   Mirrors the Seed Jobs pattern. Seeds the `content` CPT.
   ───────────────────────────────────────────────────────────────────────── */

function pd_seed_content(): array {
    $results = [];

    /* ── Wipe existing content posts ────────────────────────────────────── */
    // 'post_status' => 'any' is essential — the default only returns published
    // posts, leaving Scheduled/draft orphans behind on every re-seed.
    $existing = get_posts(['post_type' => 'content', 'posts_per_page' => -1, 'fields' => 'ids', 'post_status' => 'any']);
    foreach ($existing as $id) {
        wp_delete_post($id, true);
    }

    /* ── Shared content_blocks text ─────────────────────────────────────── */
    $lorem = '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>';

    // Default introduction paragraph (per-item override via 'introduction').
    $lorem_intro = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.';

    // Anchor all dates to real UTC (time()) and pass an explicit post_date_gmt
    // so WordPress compares THAT directly to "now" and never flags a post as
    // "Scheduled". Every post is at least a day in the past, ordered newest-first
    // by definition order (each 10 days older than the previous).
    $now_utc = time();

    foreach (pd_seed_content_definitions() as $index => $item) {
        $ts            = $now_utc - ((($index * 10) + 1) * DAY_IN_SECONDS);
        $post_date_gmt = gmdate('Y-m-d H:i:s', $ts);
        $post_date     = get_date_from_gmt($post_date_gmt);

        $post_id = wp_insert_post([
            'post_type'     => 'content',
            'post_status'   => 'publish',
            'post_title'    => $item['title'],
            'post_date'     => $post_date,
            'post_date_gmt' => $post_date_gmt,
        ]);

        if (!$post_id || is_wp_error($post_id)) {
            $results[] = ['action' => 'failed', 'title' => $item['title'], 'id' => 0, 'reason' => 'wp_insert_post failed'];
            continue;
        }

        // Resolve this post's image: content-post-{n}.png in the media library.
        $image_url = home_url('/wp-content/uploads/2026/07/content-post-' . (int) $item['image'] . '.png');
        $image_id  = attachment_url_to_postid($image_url);

        // Content = simple rich text body.
        $rich_text = '<h2>Waar het om draait</h2>' . $lorem . '<h2>Wat je kunt verwachten</h2><ul><li>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore.</li><li>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt.</li><li>Dolor sit amet consectetur adipiscing elit, sed do eiusmod tempor incididunt.</li></ul>';

        update_field('title',        $item['title'],       $post_id);
        update_field('date',         get_date_from_gmt($post_date_gmt, 'Ymd'), $post_id); // matches post_date
        update_field('introduction', $item['introduction'] ?? $lorem_intro, $post_id);
        update_field('content',      $rich_text,            $post_id);

        // Category → "Categorieën" taxonomy term (create if it doesn't exist yet).
        $term = get_term_by('name', $item['category'], 'content_categorie');
        if (!$term) {
            $ins  = wp_insert_term($item['category'], 'content_categorie');
            $term = is_wp_error($ins) ? null : get_term($ins['term_id'], 'content_categorie');
        }
        if ($term) {
            wp_set_object_terms($post_id, [(int) $term->term_id], 'content_categorie');
        }
        // Opdrachtgever is only used for Case items (matches the field's conditional logic).
        if ($item['category'] === 'Case' && !empty($item['opdrachtgever'])) {
            update_field('opdrachtgever', $item['opdrachtgever'], $post_id);
        }
        if ($image_id) {
            update_field('image', $image_id, $post_id);
            set_post_thumbnail($post_id, $image_id);
        }

        $results[] = ['action' => 'created', 'title' => $item['title'], 'id' => $post_id, 'reason' => $item['category'] . ' · img ' . (int) $item['image']];
    }

    return $results;
}

function pd_seed_content_definitions(): array {
    // Categories match the content-overview label styles: Case, Blog, Nieuws, Team.
    // Posts 1–9 mirror the design mockup; 10–15 reuse images 1–6.
    // 'image' = the {n} in content-post-{n}.png. Case items carry an 'opdrachtgever'.
    // Dates are assigned at seed time relative to "now" in definition order
    // (first = newest), so no fixed dates are needed here.
    return [
        ['title' => 'Robert bouwt verder: van Logistiek naar Supply Chain', 'category' => 'Team', 'image' => 1],
        ['title' => 'IT-talent vinden in een krappe markt? Zo pakt Intermax het aan', 'category' => 'Case', 'image' => 3, 'opdrachtgever' => 'INTERMAX', 'introduction' => 'Intermax is een toonaangevende, Nederlandse IT-dienstverlener die zich volledig richt op het ondersteunen van zorgorganisaties met veilige, betrouwbare en innovatieve IT-oplossingen. Werken bij Intermax betekent onderdeel worden van een hecht team van ruim 100 bevlogen collega’s die zich elke dag inzetten om de zorg in Nederland beter te maken.'],
        ['title' => 'Binnen één week van aanvraag naar plaatsing: het succesverhaal bij KDZ Express', 'category' => 'Blog', 'image' => 2],
        ['title' => 'SalesValue\'s succes met RaaS: in drie maanden tijd meer dan 430 sollicitanten', 'category' => 'Case', 'image' => 4, 'opdrachtgever' => 'SALESVALUE'],
        ['title' => 'Maak kennis met Hélène Lockhorst, onze nieuwe Recruitment Marketeer!', 'category' => 'Nieuws', 'image' => 6],
        ['title' => 'Recruitment = Marketing: zo blijf je aantrekkelijk in een concurrerende arbeidsmarkt', 'category' => 'Blog', 'image' => 7],
        ['title' => 'Recruitment as a Service: de slimme aanpak om je wervingsdruk te verlagen', 'category' => 'Blog', 'image' => 9],
        ['title' => 'De impact van AI en automatisering op supply chain management', 'category' => 'Blog', 'image' => 8],
        ['title' => 'Een doelgerichte wervingscampagne die het personeelstekort succesvol aanpakt en de bedrijfsvoering geoptimaliseerd', 'category' => 'Case', 'image' => 5, 'opdrachtgever' => 'MEXT'],

        ['title' => 'Vijf recruitmenttrends om in de gaten te houden', 'category' => 'Blog', 'image' => 1],
        ['title' => 'Hoe TechFlow binnen twee maanden zijn engineeringteam verdubbelde', 'category' => 'Case', 'image' => 2, 'opdrachtgever' => 'TECHFLOW'],
        ['title' => 'Ons team verwelkomt drie nieuwe consultants', 'category' => 'Nieuws', 'image' => 3],
        ['title' => 'Employer branding: waarom het écht het verschil maakt', 'category' => 'Blog', 'image' => 4],
        ['title' => 'Een dag met ons salesteam', 'category' => 'Team', 'image' => 5],
        ['title' => 'GreenLine schaalt op met Recruitment as a Service en vult 60 vacatures', 'category' => 'Case', 'image' => 6, 'opdrachtgever' => 'GREENLINE'],
    ];
}

/* ─────────────────────────────────────────────────────────────────────────
   Tools → Seed Content — wp-admin page
   ───────────────────────────────────────────────────────────────────────── */

add_action('admin_menu', function () {
    if (!pd_is_local()) return; // dev-only tool — hidden off .local
    add_management_page(
        'Seed Content',
        'Seed Content',
        'manage_options',
        'pd-seed-content',
        'pd_render_seed_content_page'
    );
});

function pd_render_seed_content_page(): void {
    if (!current_user_can('manage_options')) {
        wp_die('Insufficient permissions.');
    }

    $results       = null;
    $content_count = count(pd_seed_content_definitions());

    if (
        isset($_POST['pd_seed_content_submit'])
        && check_admin_referer('pd_seed_content_action', 'pd_seed_content_nonce')
    ) {
        $results = pd_seed_content();
    }

    $current_count = wp_count_posts('content')->publish ?? 0;
    ?>
    <div class="wrap">
        <h1>Seed Content</h1>
        <p style="max-width: 720px;">
            Deletes all existing <strong>content</strong> posts and recreates
            <?php echo $content_count; ?> fresh ones from the theme's seed definitions,
            each with a set of content blocks (text, accordion, image).
            <strong>This is destructive</strong> — any manually created content will be deleted.
        </p>

        <div class="notice notice-warning" style="max-width: 720px;">
            <p>
                <strong><?php echo (int) $current_count; ?> content post(s)</strong> currently in the database.
                Running the seed will delete all of them and insert <?php echo $content_count; ?> fresh ones.
            </p>
        </div>

        <?php if ($results !== null) :
            $created = array_filter($results, fn($r) => $r['action'] === 'created');
            $failed  = array_filter($results, fn($r) => $r['action'] === 'failed');
        ?>
            <div class="notice notice-success" style="max-width: 720px;">
                <p>
                    <strong><?php echo count($created); ?> post(s) created<?php echo count($failed) ? ', ' . count($failed) . ' failed' : ''; ?>.</strong>
                </p>
                <table class="widefat striped" style="margin-top: 8px;">
                    <thead>
                        <tr>
                            <th style="width: 90px;">Status</th>
                            <th>Title</th>
                            <th style="width: 70px;">Post ID</th>
                            <th>Category</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $row) :
                            $color = $row['action'] === 'created' ? '#46b450' : '#d63c3c';
                        ?>
                            <tr>
                                <td><strong style="color: <?php echo esc_attr($color); ?>;"><?php echo esc_html(strtoupper($row['action'])); ?></strong></td>
                                <td><?php echo esc_html($row['title']); ?></td>
                                <td><?php echo $row['id'] ? (int) $row['id'] : '—'; ?></td>
                                <td><em><?php echo esc_html($row['reason'] ?? ''); ?></em></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <form method="post" style="margin-top: 24px;">
            <?php wp_nonce_field('pd_seed_content_action', 'pd_seed_content_nonce'); ?>
            <label style="display:flex; align-items:center; gap:8px; margin-bottom:12px; font-weight:600;">
                <input type="checkbox" id="pd_seed_content_confirm">
                I understand this will delete all existing content posts and cannot be undone.
            </label>
            <?php submit_button('Seed content', 'primary large', 'pd_seed_content_submit', false, ['id' => 'pd_seed_content_btn', 'disabled' => 'disabled']); ?>
        </form>
        <script>
        document.getElementById('pd_seed_content_confirm').addEventListener('change', function () {
            document.getElementById('pd_seed_content_btn').disabled = !this.checked;
        });
        </script>
    </div>
    <?php
}
