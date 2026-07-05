<?php

add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) return;

    acf_add_local_field_group([
        'key'    => 'group_content_overview',
        'title'  => 'Block - Content Overview',
        'fields' => [
            [
                'key'           => 'field_co_heading',
                'label'         => 'Heading',
                'name'          => 'heading',
                'type'          => 'text',
                'default_value' => 'Content hub',
            ],
            [
                'key'           => 'field_co_cat_placeholder',
                'label'         => 'Category Dropdown Placeholder',
                'name'          => 'category_placeholder',
                'type'          => 'text',
                'default_value' => 'Kies een categorie',
                'wrapper'       => ['width' => '50'],
            ],
            [
                'key'           => 'field_co_search_placeholder',
                'label'         => 'Search Placeholder',
                'name'          => 'search_placeholder',
                'type'          => 'text',
                'default_value' => 'Zoek op trefwoord',
                'wrapper'       => ['width' => '50'],
            ],
        ],
        'location' => [
            [['param' => 'block', 'operator' => '==', 'value' => 'acf/content-overview']],
        ],
        'active' => true,
    ]);
});
