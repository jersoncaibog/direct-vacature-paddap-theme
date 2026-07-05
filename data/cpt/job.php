<?php

add_action('init', function () {
	$post_types[] = [
		'slug'        => 'job',
		'singular'    => 'Vacature',
		'plural'      => 'Vacatures',
		'gutenberg'   => false,
		'dashicon'    => 'dashicons-welcome-write-blog',
		'supports'    => [],
		// Front-end URL is /vacatures/{slug}/. Internal post_type slug stays 'job'
		// so existing code references (post_type queries, etc.) don't need to change.
		// has_archive disabled because the existing /vacatures/ page renders the listing.
		'rewrite'     => 'vacatures',
		'has_archive' => false,
		// Position in the admin sidebar. 5 = right below Posts.
		'menu_position' => 5,
	];

	load_post_types($post_types);
});

add_action('admin_head', function () {
	global $post_type;
	if ($post_type !== 'job') return;
	echo '<style>#titlediv, #postdivrich, #postdiv { display: none !important; }</style>';
});

add_action('wp_enqueue_scripts', function(){
	wp_register_style('job-details', get_template_directory_uri() . '/assets/css/global.job-details.css', [], time(), "all");

	if (is_singular('job')) {
		wp_enqueue_style('job-details');
		wp_enqueue_style('single-job', get_template_directory_uri() . '/assets/job/single-job.css', [], time(), "all");
	}
});