<?php

/**
 * Registers one or more CPTs from a simplified config array, auto-generating
 * the full labels array from 'singular'/'plural' instead of writing it by hand.
 */
function load_post_types($post_types = array()) {
	if (count($post_types) > 0) {
		foreach ($post_types as $post_type) {
			$labels = array(
				'name'               => _x( $post_type['plural'], 'post type general name', 'paddap' ),
				'singular_name'      => _x( $post_type['singular'], 'post type singular name', 'paddap' ),
				'menu_name'          => _x( $post_type['plural'], 'admin menu', 'paddap' ),
				'name_admin_bar'     => _x( $post_type['singular'], 'add new on admin bar', 'paddap' ),
				'add_new'            => _x( 'Add New', $post_type['singular'], 'paddap' ),
				'add_new_item'       => __( 'Add New '.$post_type['singular'], 'paddap' ),
				'new_item'           => __( 'New '.$post_type['singular'], 'paddap' ),
				'edit_item'          => __( 'Edit '.$post_type['singular'], 'paddap' ),
				'view_item'          => __( 'View '.$post_type['singular'], 'paddap' ),
				'all_items'          => __( 'All '.$post_type['plural'], 'paddap' ),
				'search_items'       => __( 'Search '.$post_type['plural'], 'paddap' ),
				'parent_item_colon'  => __( 'Parent '.$post_type['plural'].':', 'paddap' ),
				'not_found'          => __( 'No '.$post_type['plural'].' found.', 'paddap' ),
				'not_found_in_trash' => __( 'No '.$post_type['plural'].' found in Trash.', 'paddap' )
			);

			$args = array(
				'labels'      => $labels,
				'public'      => true,
				'has_archive' => $post_type['has_archive'] ?? true,
				'show_in_rest' => true,
				'supports'    => $post_type['supports'] ?? array('title', 'editor', 'thumbnail', 'author'),
				'menu_icon'   => $post_type['dashicon']
			);

			if (isset($post_type['menu_position'])) {
				$args['menu_position'] = $post_type['menu_position'];
			}

			if (isset($post_type['rewrite']) && $post_type['rewrite'] != '') {
				$args['rewrite'] = array( 'slug' => $post_type['rewrite'], 'with_front' => false );
			}

			if (isset($post_type['gutenberg'])) {
				$args['show_in_rest'] = $post_type['gutenberg'];
			}

			register_post_type($post_type['slug'], $args);
		}
	}
}