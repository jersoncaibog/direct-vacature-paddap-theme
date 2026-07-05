<?php

add_action('init', function () {
    register_post_type('content', [
        'labels' => [
            'name'               => 'Content',
            'singular_name'      => 'Content item',
            'add_new_item'       => 'Add New Content item',
            'edit_item'          => 'Edit Content item',
            'view_item'          => 'View Content item',
            'all_items'          => 'All Content',
            'search_items'       => 'Search Content',
            'not_found'          => 'No content found.',
            'not_found_in_trash' => 'No content found in Trash.',
        ],
        'public'        => true,
        'has_archive'   => false,
        'show_in_rest'  => false,
        // 'thumbnail' lets editors set a Featured Image; the overview template will
        // use it as a fallback when the ACF Image field is empty.
        'supports'      => ['thumbnail'],
        // Same icon as Vacatures, placed directly below it in the admin sidebar.
        // Vacatures is at menu_position 5; 6 slots in just under it, before Media (10).
        'menu_icon'     => 'dashicons-welcome-write-blog',
        'menu_position' => 7,
        'rewrite'       => ['slug' => 'content'],
    ]);
});

add_action('admin_head', function () {
    global $post_type;
    if ($post_type !== 'content') return;
    echo '<style>#titlediv, #postdivrich, #postdiv { display: none !important; }</style>';
});
