<?php

add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) return;

    acf_add_local_field_group([
        'key'    => 'group_testimonials',
        'title'  => 'Testimonials',
        'fields' => [
            [
                'key'           => 'field_testi_heading',
                'label'         => 'Heading',
                'name'          => 'heading',
                'type'          => 'text',
                'default_value' => "Klanten en Collega's",
                'wrapper'       => ['width' => '50'],
            ],
            [
                'key'           => 'field_testi_heading_highlight',
                'label'         => 'Heading Highlight (green)',
                'name'          => 'heading_highlight',
                'type'          => 'text',
                'default_value' => 'Aan het woord',
                'wrapper'       => ['width' => '50'],
            ],
            [
                'key'          => 'field_testi_items',
                'label'        => 'Testimonials',
                'name'         => 'testimonials',
                'type'         => 'repeater',
                'button_label' => 'Add Testimonial',
                'layout'       => 'block',
                'sub_fields'   => [
                    [
                        'key'     => 'field_testi_quote',
                        'label'   => 'Quote',
                        'name'    => 'quote',
                        'type'    => 'textarea',
                        'rows'    => 4,
                        'wrapper' => ['width' => '100'],
                    ],
                    [
                        'key'     => 'field_testi_name',
                        'label'   => 'Name',
                        'name'    => 'name',
                        'type'    => 'text',
                        'wrapper' => ['width' => '50'],
                    ],
                    [
                        'key'     => 'field_testi_role',
                        'label'   => 'Role / Company',
                        'name'    => 'role',
                        'type'    => 'text',
                        'wrapper' => ['width' => '50'],
                    ],
                    [
                        'key'           => 'field_testi_avatar',
                        'label'         => 'Avatar',
                        'name'          => 'avatar',
                        'type'          => 'image',
                        'return_format' => 'url',
                        'preview_size'  => 'thumbnail',
                        'wrapper'       => ['width' => '100'],
                    ],
                ],
            ],
        ],
        'location' => [
            [['param' => 'block', 'operator' => '==', 'value' => 'acf/testimonials']],
        ],
        'active' => true,
    ]);
});
