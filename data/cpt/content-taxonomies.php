<?php

/**
 * Custom taxonomies for the Content post type.
 * Hierarchical so the admin shows a checkbox UI rather than tag input.
 *
 * Note: the taxonomy key can't be "category" — that's reserved by WordPress
 * core for posts — so the key is "content_categorie" with a "categorie" slug.
 */
add_action('init', function () {
    register_taxonomy('content_categorie', ['content'], [
        'labels' => [
            'name'          => 'Categorieën',
            'singular_name' => 'Categorie',
            'menu_name'     => 'Categorieën',
            'all_items'     => 'Alle categorieën',
            'edit_item'     => 'Categorie bewerken',
            'view_item'     => 'Categorie bekijken',
            'update_item'   => 'Categorie bijwerken',
            'add_new_item'  => 'Nieuwe categorie toevoegen',
            'new_item_name' => 'Naam nieuwe categorie',
            'search_items'  => 'Categorieën zoeken',
            'not_found'     => 'Geen categorieën gevonden.',
        ],
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'categorie', 'with_front' => false],
    ]);

    // Seed the default categories once (matches the content-overview labels).
    if (!get_option('sp_content_categorie_seeded')) {
        foreach (['Team', 'Case', 'Nieuws', 'Blog'] as $term) {
            if (!term_exists($term, 'content_categorie')) {
                wp_insert_term($term, 'content_categorie');
            }
        }
        update_option('sp_content_categorie_seeded', 1);
    }
});
