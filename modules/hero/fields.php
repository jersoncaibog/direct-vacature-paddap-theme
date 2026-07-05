<?php

add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key'    => 'group_hero_block',
        'title'  => 'Block - Hero',
        'fields' => [

            // ─── Content ────────────────────────────────────────────────
            [
                'key'           => 'field_hero_heading',
                'label'         => 'Heading',
                'name'          => 'heading',
                'type'          => 'text',
                'default_value' => 'Vandaag solliciteren, morgen direct aan de slag',
            ],
            [
                'key'           => 'field_hero_heading_highlight',
                'label'         => 'Highlighted Word(s)',
                'name'          => 'heading_highlight',
                'type'          => 'text',
                'instructions'  => 'The word or phrase from the heading to render in the green italic accent font. Must match the heading text exactly.',
                'default_value' => 'direct',
            ],
            [
                'key'           => 'field_hero_subheading',
                'label'         => 'Subheading',
                'name'          => 'subheading',
                'type'          => 'textarea',
                'rows'          => 3,
                'new_lines'     => '',
            ],

            // ─── Search bar ─────────────────────────────────────────────
            [
                'key'           => 'field_hero_functie_placeholder',
                'label'         => 'Keyword Field Placeholder',
                'name'          => 'functie_placeholder',
                'type'          => 'text',
                'default_value' => 'Functie of trefwoord',
                'wrapper'       => ['width' => '50'],
            ],
            [
                'key'           => 'field_hero_locatie_placeholder',
                'label'         => 'Location Field Placeholder',
                'name'          => 'locatie_placeholder',
                'type'          => 'text',
                'default_value' => 'Locatie',
                'wrapper'       => ['width' => '50'],
            ],
            [
                'key'           => 'field_hero_button_label',
                'label'         => 'Search Button Label',
                'name'          => 'button_label',
                'type'          => 'text',
                'default_value' => 'Zoek banen',
            ],

            // ─── Quick filters ──────────────────────────────────────────
            [
                'key'           => 'field_hero_filters_label',
                'label'         => 'Quick Filters Label',
                'name'          => 'filters_label',
                'type'          => 'text',
                'default_value' => 'Populair:',
            ],
            [
                'key'          => 'field_hero_quick_filters',
                'label'        => 'Quick Filters',
                'name'         => 'quick_filters',
                'type'         => 'repeater',
                'instructions' => 'Popular filter chips shown under the search bar.',
                'layout'       => 'table',
                'button_label' => 'Add filter',
                'sub_fields'   => [
                    [
                        'key'     => 'field_hero_quick_filter_label',
                        'label'   => 'Label',
                        'name'    => 'label',
                        'type'    => 'text',
                        'wrapper' => ['width' => '40'],
                    ],
                    [
                        'key'          => 'field_hero_quick_filter_link',
                        'label'        => 'Link',
                        'name'         => 'link',
                        'type'         => 'link',
                        'instructions' => 'Optional. When set, the chip becomes a link; otherwise it renders as a plain button.',
                        'return_format' => 'array',
                        'wrapper'      => ['width' => '60'],
                    ],
                ],
            ],

            // ─── Spacing (optional overrides) ───────────────────────────
            [
                'key'          => 'field_hero_padding_top',
                'label'        => 'Padding Top',
                'name'         => 'padding_top',
                'type'         => 'number',
                'instructions' => 'Optional. Overrides the default top padding (160px mobile / 200px desktop, which includes the header offset). Applies to all screen sizes. Leave empty to keep the responsive default.',
                'append'       => 'px',
                'min'          => 0,
                'wrapper'      => ['width' => '50'],
            ],
            [
                'key'          => 'field_hero_padding_bottom',
                'label'        => 'Padding Bottom',
                'name'         => 'padding_bottom',
                'type'         => 'number',
                'instructions' => 'Optional. Overrides the default bottom padding (80px mobile / 120px desktop). Applies to all screen sizes. Leave empty to keep the responsive default.',
                'append'       => 'px',
                'min'          => 0,
                'wrapper'      => ['width' => '50'],
            ],
        ],
        'location' => [
            [
                [
                    'param'    => 'block',
                    'operator' => '==',
                    'value'    => 'acf/hero-block',
                ],
            ],
        ],
        'menu_order'            => 0,
        'position'              => 'normal',
        'style'                 => 'default',
        'label_placement'       => 'top',
        'instruction_placement' => 'label',
        'active'                => true,
    ]);
});
