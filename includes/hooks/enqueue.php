<?php

add_action('wp_enqueue_scripts', function(){
	wp_enqueue_style('tailwind', get_template_directory_uri() . '/assets/css/tailwind.css', [], ver(), 'all');
	wp_enqueue_script('app', get_template_directory_uri() . '/assets/js/app.js', [], ver(), true);

	$contact = function_exists('get_field') ? (get_field('contact', 'option') ?: []) : [];
	wp_add_inline_script('app', 'window.pdWhatsapp=' . wp_json_encode([
		'url'  => $contact['whatsapp_url'] ?? '',
		'show' => true,
	]) . ';', 'before');
	wp_enqueue_script('paddap-favorites', get_template_directory_uri() . '/assets/js/favorites.js', [], ver(), true);

	wp_enqueue_script('image-text-section', get_template_directory_uri() . '/modules/image-text-section/script.js', [], ver(), true);
	wp_enqueue_script('testimonials', get_template_directory_uri() . '/modules/testimonials/script.js', [], ver(), true);

	// RecruitNow Cockpit widget scripts — only enqueued where the blocks render
	$rn = function_exists('get_field') ? (get_field('recruitnow', 'option') ?: []) : [];
	$rn_url = isset($rn['cockpit_url']) ? rtrim((string) $rn['cockpit_url'], '/') : '';

	if ($rn_url !== '') {
		$needs_app = is_singular('job') || (is_singular() && has_block('acf/job-application'));
		$needs_enr = is_singular() && has_block('acf/open-application');

		if ($needs_app) {
			wp_enqueue_script(
				'recruitnow-application',
				$rn_url . '/jobsite/scripts/jobboard-application-form-v2.js',
				[], null, true
			);
		}
		if ($needs_enr) {
			wp_enqueue_style(
				'recruitnow-enrollment-style',
				$rn_url . '/widgets/enrollment/recruitnow-open-enrollment-stylesheet.css',
				[], null
			);
			wp_enqueue_script(
				'recruitnow-enrollment',
				$rn_url . '/widgets/enrollment/recruitnow-open-enrollment-widget.js',
				[], null, true
			);
		}
	}

	// Load Google Maps + Places where a location autocomplete exists:
	// the job-overview filter, the /vacatures page, and the travel-time
	// block on single job pages (which also needs Directions).
	$needs_places = (is_singular() && has_block('acf/job-overview'))
		|| is_page('vacatures')
		|| is_singular('job');
	if ($needs_places) {
		$gmaps_key = function_exists('pd_google_maps_api_key') ? pd_google_maps_api_key() : '';
		if ($gmaps_key !== '') {
			wp_enqueue_script(
				'google-maps-places',
				'https://maps.googleapis.com/maps/api/js?' . http_build_query([
					'key'       => $gmaps_key,
					'libraries' => 'places',
					'loading'   => 'async',
				]),
				[],
				null,
				true
			);
		}
	}

	/* Register Global Styles */
});

add_filter('show_admin_bar', '__return_false');

// Disable Gravity Forms' built-in CSS — we style forms in theme CSS.
add_filter('gform_disable_css', '__return_true');
// GF 2.7+ ships a separate "theme framework" stylesheet (foundation/orbital)
// that gform_disable_css does NOT cover. It loads unlayered, so its input/
// button rules override our @layer components field styling. Disable it so
// the shared .field beige styling applies to Gravity Forms too.
add_filter('gform_disable_form_theme_css', '__return_true');
add_filter('gform_disable_form_legacy_css', '__return_true');
add_action('wp_print_styles', function () {
    foreach ([
        'gforms_reset_css', 'gforms_formsmain_css', 'gforms_ready_class_css',
        'gforms_browsers_css', 'gform_theme_components', 'gform_foundation_css',
        'gform_orbital_theme', 'gform_framework_css', 'gravity-theme',
        'gravity_forms_theme_foundation', 'gravity_forms_theme_framework',
        'gravity_forms_orbital_theme',
    ] as $handle) {
        wp_dequeue_style($handle);
        wp_deregister_style($handle);
    }
}, 100);

/**
 * Resolve the Google Maps API key. Tries (in order):
 *   1. PD_GOOGLE_MAPS_API_KEY constant in wp-config.php (project-scoped name —
 *      do NOT use generic GOOGLE_MAPS_API_KEY because some plugins hijack it
 *      with placeholder values like 'YOUR_API_KEY_HERE')
 *   2. Site Settings → Integrations field (stored as wp_options row)
 *
 * Returns '' if no usable key is found. Obvious placeholder strings are
 * rejected as a safety net.
 */
function pd_google_maps_api_key() {
    static $cached = null;
    if ($cached !== null) return $cached;

    $candidates = [];
    if (defined('PD_GOOGLE_MAPS_API_KEY') && PD_GOOGLE_MAPS_API_KEY) {
        $candidates[] = (string) PD_GOOGLE_MAPS_API_KEY;
    }
    $candidates[] = (string) get_option('options_google_maps_api_key', '');

    $cached = '';
    foreach ($candidates as $candidate) {
        $candidate = trim($candidate);
        if ($candidate === '') continue;
        if (stripos($candidate, 'YOUR_API_KEY') !== false) continue; // reject placeholders
        $cached = $candidate;
        break;
    }
    return $cached;
}

// Intercept reads of acf_get_setting('google_api_key') at high priority so we
// beat any plugin that calls acf_update_setting() with a wrong value (e.g.
// the job-alert plugin stamping the literal "YOUR_API_KEY_HERE" placeholder).
// Filters run on every read, so this wins regardless of who set the value last.
add_filter('acf/settings/google_api_key', function ($key) {
    $resolved = pd_google_maps_api_key();
    return $resolved !== '' ? $resolved : $key;
}, 9999);

// Diagnostic — confirms the filter is winning.
add_action('admin_footer', function () {
    if (!function_exists('acf_get_setting')) return;
    $final = (string) acf_get_setting('google_api_key');
    $opt   = (string) get_option('options_google_maps_api_key', '');
    $resolved = function_exists('pd_google_maps_api_key') ? pd_google_maps_api_key() : '(no helper)';
    echo "<!-- [pd-maps] final acf_get_setting = '" . esc_html($final) . "' | option = '" . esc_html($opt) . "' | resolved helper = '" . esc_html($resolved) . "' -->\n";
});

// Output favicon from Site Settings → General → Favicon field.
add_action('wp_head', function () {
    $general = function_exists('get_field') ? (get_field('general', 'option') ?: []) : [];
    $favicon  = $general['favicon'] ?? null;
    if (empty($favicon['url'])) return;
    $url  = esc_url($favicon['url']);
    $mime = esc_attr($favicon['mime_type'] ?? 'image/png');
    echo "<link rel=\"icon\" href=\"{$url}\" type=\"{$mime}\">\n";
}, 1);
