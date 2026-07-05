<?php

function ver() {
	$env = 'DEV';
	return $env == 'DEV' ? time() : '1.0.0';
}

/**
 * True when the site is running on a local ".local" host (e.g. direct-vacature.local).
 * Used to gate dev-only tooling (the Tools → Seed * pages) so it never appears
 * on staging/production. Reads home_url() (not $_SERVER) so it's reliable in
 * cron/CLI/REST contexts too.
 */
function pd_is_local(): bool {
	$host = wp_parse_url(home_url(), PHP_URL_HOST);
	return is_string($host) && str_ends_with($host, '.local');
}

function get_file_includes($type = null) {
    $files_dir = get_template_directory() . '/' . $type;

    if (is_dir($files_dir)) {
    	$files = array_diff(scandir($files_dir), array('.', '..'));

    	if ($type === 'modules') {
	    	foreach ($files as $file) {
				$current_path = $files_dir . '/' . $file;

				if (is_dir($current_path)) {
					$path_files = array_diff(scandir($current_path), array('.', '..'));

					// if (in_array($file . '.php', $path_files)) {
					if (in_array('module.php', $path_files)) {
						//require $current_path . '/' . $file . '.php';
						require $current_path . '/module.php';
					}

					if (in_array('fields.php', $path_files)) {
						require $current_path . '/fields.php';
					}
				}
			}
    	} else {
    		if (count($files) > 0) {
				foreach ($files as $file) {
					if (pathinfo($file, PATHINFO_EXTENSION) !== 'php') continue;
					require $files_dir . '/' . $file;
				}
			}
    	}
	    
    }
}

add_action('after_setup_theme', function(){
	get_file_includes('data/cpt');
	get_file_includes('includes/functions');
	get_file_includes('includes/hooks');
	get_file_includes('data/options');
	get_file_includes('components');
	get_file_includes('modules');
});

// Register nav menu support and primary location
add_action('after_setup_theme', function() {
    add_theme_support('menus');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_editor_style('assets/css/reset.css');
    add_editor_style('assets/css/tailwind.css');
    register_nav_menus([
        'primary'             => __('Primary Menu', 'your-textdomain'),
        'footer_werkzoekenden' => __('Footer: Voor werkzoekenden', 'your-textdomain'),
        'footer_werkgevers'    => __('Footer: Voor werkgevers', 'your-textdomain'),
        'footer_over_ons'      => __('Footer: Over ons', 'your-textdomain'),
        'footer_sectoren'      => __('Footer: Sectoren', 'your-textdomain'),
        'footer_legal'         => __('Footer: Legal links', 'your-textdomain'),
    ]);
});