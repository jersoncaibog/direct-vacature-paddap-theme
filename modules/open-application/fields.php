<?php

add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) return;

    acf_add_local_field_group([
        'key'    => 'group_open_application_block',
        'title'  => 'Block - Open Sollicitatie',
        'fields' => [

            // ─── Content ───────────────────────────────────────────────────
            [
                'key'       => 'field_oa_content_tab',
                'label'     => 'Content',
                'type'      => 'tab',
                'placement' => 'left',
            ],
            [
                'key'   => 'field_oa_label',
                'label' => 'Eyebrow Label',
                'name'  => 'label',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_oa_heading',
                'label' => 'Heading',
                'name'  => 'heading',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_oa_subheading',
                'label' => 'Subheading',
                'name'  => 'subheading',
                'type'  => 'textarea',
                'rows'  => 3,
            ],

            // ─── Form ──────────────────────────────────────────────────────
            [
                'key'       => 'field_oa_form_tab',
                'label'     => 'Form',
                'type'      => 'tab',
                'placement' => 'left',
            ],
            [
                'key'           => 'field_oa_form_id',
                'label'         => 'Gravity Form ID',
                'name'          => 'form_id',
                'type'          => 'number',
                'instructions'  => 'ID of the Gravity Form to render. Find it in Forms > All Forms (the "ID" column).',
                'default_value' => 3,
                'min'           => 1,
                'step'          => 1,
            ],
            [
                'key'           => 'field_oa_submit_label',
                'label'         => 'Submit Button Label',
                'name'          => 'submit_label',
                'type'          => 'text',
                'default_value' => 'Verstuur sollicitatie',
            ],

            // ─── Settings ──────────────────────────────────────────────────
            [
                'key'       => 'field_oa_settings_tab',
                'label'     => 'Settings',
                'type'      => 'tab',
                'placement' => 'left',
            ],
            [
                'key'            => 'field_oa_bg_color',
                'label'          => 'Background Color',
                'name'           => 'bg_color',
                'type'           => 'color_picker',
                'enable_opacity' => 1,
            ],
            [
                'key'           => 'field_oa_theme_color',
                'label'         => 'Theme Color',
                'name'          => 'theme_color',
                'type'          => 'select',
                'choices'       => ['dark' => 'Dark', 'green' => 'Green'],
                'default_value' => 'dark',
                'return_format' => 'value',
                'instructions'  => 'Applied to the dot, submit button, file picker, and input focus ring.',
            ],

            // ─── Spacings ──────────────────────────────────────────────────
            [
                'key'       => 'field_oa_spacings_tab',
                'label'     => 'Spacings',
                'type'      => 'tab',
                'placement' => 'left',
            ],
            [
                'key'        => 'field_oa_spacings',
                'label'      => 'Spacings',
                'name'       => 'spacings',
                'type'       => 'group',
                'layout'     => 'row',
                'sub_fields' => [
                    [
                        'key'           => 'field_oa_spacings_pt',
                        'label'         => 'Padding Top',
                        'name'          => 'padding_top',
                        'type'          => 'true_false',
                        'default_value' => 1,
                        'ui'            => 1,
                    ],
                    [
                        'key'           => 'field_oa_spacings_pb',
                        'label'         => 'Padding Bottom',
                        'name'          => 'padding_bottom',
                        'type'          => 'true_false',
                        'default_value' => 1,
                        'ui'            => 1,
                    ],
                ],
            ],

        ],
        'location' => [
            [
                [
                    'param'    => 'block',
                    'operator' => '==',
                    'value'    => 'acf/open-application-block',
                ],
            ],
        ],
        'active' => true,
    ]);
});
