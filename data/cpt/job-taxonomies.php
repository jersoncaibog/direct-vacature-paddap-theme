<?php

/**
 * Custom taxonomies for the Job (Vacatures) post type.
 * All hierarchical so the admin shows a checkbox UI rather than tag input.
 */
add_action('init', function () {
    // key => [plural label, singular label, url slug]
    $taxonomies = [
        'recruiter'         => ['Recruiters',        'Recruiter',        'recruiter'],
        'dienstverband'     => ['Dienstverbanden',   'Dienstverband',    'dienstverband'],
        'opdrachtgever'     => ['Opdrachtgevers',    'Opdrachtgever',    'opdrachtgever'],
        'skill'             => ['Skills',            'Skill',            'skill'],
        'opleidingsniveau'  => ['Opleidingsniveaus', 'Opleidingsniveau', 'opleidingsniveau'],
    ];

    foreach ($taxonomies as $key => [$plural, $singular, $slug]) {
        register_taxonomy($key, ['job'], [
            'labels' => [
                'name'          => $plural,
                'singular_name' => $singular,
                'menu_name'     => $plural,
                'all_items'     => 'Alle ' . $plural,
                'edit_item'     => $singular . ' bewerken',
                'view_item'     => $singular . ' bekijken',
                'update_item'   => $singular . ' bijwerken',
                'add_new_item'  => 'Nieuwe ' . $singular . ' toevoegen',
                'new_item_name' => 'Naam nieuwe ' . $singular,
                'search_items'  => $plural . ' zoeken',
                'not_found'     => 'Geen ' . $plural . ' gevonden.',
            ],
            'hierarchical'      => true,
            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
            'rewrite'           => ['slug' => $slug, 'with_front' => false],
        ]);
    }
});
