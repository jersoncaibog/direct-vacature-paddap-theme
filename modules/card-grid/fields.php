<?php

add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) return;

    acf_add_local_field_group([
        'key'    => 'group_card_grid',
        'title'  => 'Card Grid',
        'fields' => [
            [
                'key'          => 'field_cg_cards',
                'label'        => 'Cards',
                'name'         => 'cards',
                'type'         => 'repeater',
                'layout'       => 'block',
                'button_label' => 'Add card',
                'sub_fields'   => [
                    [
                        'key'           => 'field_cg_card_icon',
                        'label'         => 'Icon (upload SVG or PNG)',
                        'name'          => 'icon',
                        'type'          => 'image',
                        'return_format' => 'array',
                        'preview_size'  => 'thumbnail',
                        'mime_types'    => 'svg,png',
                    ],
                    [
                        'key'          => 'field_cg_card_icon_svg',
                        'label'        => 'Icon SVG (paste)',
                        'name'         => 'icon_svg',
                        'type'         => 'textarea',
                        'rows'         => 4,
                        'instructions' => 'Paste raw SVG markup. Overrides the uploaded icon.',
                    ],
                    [
                        'key'   => 'field_cg_card_title',
                        'label' => 'Title',
                        'name'  => 'title',
                        'type'  => 'text',
                    ],
                    [
                        'key'          => 'field_cg_card_description',
                        'label'        => 'Description',
                        'name'         => 'description',
                        'type'         => 'textarea',
                        'rows'         => 2,
                        'new_lines'    => '',
                        'instructions' => "Supporting text under the title, e.g. '1.240 vacatures' or 'Gratis lunch en onbeperkte snacks'.",
                    ],
                    [
                        'key'           => 'field_cg_card_link',
                        'label'         => 'Link (optional)',
                        'name'          => 'link',
                        'type'          => 'link',
                        'return_format' => 'array',
                        'instructions'  => 'Makes the whole card clickable.',
                    ],
                ],
            ],
            [
                'key'           => 'field_cg_columns',
                'label'         => 'Columns',
                'name'          => 'columns',
                'type'          => 'button_group',
                'instructions'  => 'Maximum columns on desktop. Cards wrap onto new rows beyond this.',
                'choices'       => ['3' => '3', '4' => '4', '5' => '5', '6' => '6'],
                'default_value' => '5',
                'return_format' => 'value',
            ],
            [
                'key'           => 'field_cg_center_content',
                'label'         => 'Center align card content',
                'name'          => 'center_content',
                'type'          => 'true_false',
                'instructions'  => 'Center the icon, title and description inside each card.',
                'default_value' => 0,
                'ui'            => 1,
            ],

            // ─── Spacing (optional overrides) ───────────────────────────
            [
                'key'          => 'field_cg_padding_top',
                'label'        => 'Padding Top',
                'name'         => 'padding_top',
                'type'         => 'number',
                'instructions' => 'Optional. Overrides the default top padding (120px). Leave empty to keep the default.',
                'append'       => 'px',
                'min'          => 0,
                'wrapper'      => ['width' => '50'],
            ],
            [
                'key'          => 'field_cg_padding_bottom',
                'label'        => 'Padding Bottom',
                'name'         => 'padding_bottom',
                'type'         => 'number',
                'instructions' => 'Optional. Overrides the default bottom padding (120px). Leave empty to keep the default.',
                'append'       => 'px',
                'min'          => 0,
                'wrapper'      => ['width' => '50'],
            ],
        ],
        'location' => [
            [['param' => 'block', 'operator' => '==', 'value' => 'acf/card-grid']],
        ],
        'active' => true,
    ]);
});
