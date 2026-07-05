<?php

add_action('init', function () {
    register_post_type('werkgever', [
        'labels' => [
            'name'               => 'Werkgevers',
            'singular_name'      => 'Werkgever',
            'add_new_item'       => 'Nieuwe werkgever toevoegen',
            'edit_item'          => 'Werkgever bewerken',
            'view_item'          => 'Werkgever bekijken',
            'all_items'          => 'Alle werkgevers',
            'search_items'       => 'Werkgevers zoeken',
            'not_found'          => 'Geen werkgevers gevonden.',
            'not_found_in_trash' => 'Geen werkgevers in prullenbak.',
        ],
        'public'        => true,
        // has_archive disabled because the existing /werkgevers/ page renders the overview.
        'has_archive'   => false,
        'show_in_rest'  => false,
        // 'thumbnail' lets editors set a Featured Image; the detail template will
        // use it as a fallback when the ACF Image field is empty.
        'supports'      => ['thumbnail'],
        // Same icon as Vacatures (job) and Content, placed directly below Content
        // in the admin sidebar. Content is at menu_position 7.
        'menu_icon'     => 'dashicons-welcome-write-blog',
        'menu_position' => 8,
        // Front-end single URL is /werkgevers/{slug}/, matching the /werkgevers/
        // overview page (same pattern as the job CPT and /vacatures/).
        'rewrite'       => ['slug' => 'werkgevers'],
    ]);
});

add_action('admin_head', function () {
    global $post_type;
    if ($post_type !== 'werkgever') return;
    echo '<style>#titlediv, #postdivrich, #postdiv { display: none !important; }</style>';
});
