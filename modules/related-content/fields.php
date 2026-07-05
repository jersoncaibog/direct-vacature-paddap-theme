<?php

add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) return;

    acf_add_local_field_group([
        'key'    => 'group_related_content',
        'title'  => 'Block - Related Content',
        'fields' => [
            [
                'key'           => 'field_rc_heading',
                'label'         => 'Heading',
                'name'          => 'heading',
                'type'          => 'text',
                'default_value' => 'Gerelateerde verhalen',
            ],
            [
                'key'           => 'field_rc_source',
                'label'         => 'Categorie tonen',
                'name'          => 'source',
                'type'          => 'select',
                'instructions'  => 'Kies de categorie waarvan content getoond wordt.',
                'ui'            => 1,
                'return_format' => 'value',
                // Category choices are injected dynamically — see acf/load_field below.
                'choices'       => [],
            ],
        ],
        'location' => [
            [
                [
                    'param'    => 'block',
                    'operator' => '==',
                    'value'    => 'acf/related-content',
                ],
            ],
        ],
        'active' => true,
    ]);
});

/**
 * Populate the Related Content "source" select with every "content_categorie"
 * term, keyed by term slug, so editors pick which category to show.
 */
add_filter('acf/load_field/key=field_rc_source', function ($field) {
    $terms = get_terms([
        'taxonomy'   => 'content_categorie',
        'hide_empty' => false,
    ]);

    if (!empty($terms) && !is_wp_error($terms)) {
        foreach ($terms as $term) {
            $field['choices'][$term->slug] = $term->name;
        }
    }

    return $field;
});
