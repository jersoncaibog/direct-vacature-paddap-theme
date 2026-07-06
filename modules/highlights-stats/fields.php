<?php

add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) return;

    acf_add_local_field_group([
        'key'    => 'group_highlights_stats',
        'title'  => 'Highlights & Stats',
        'fields' => [
            [
                'key'          => 'field_hs_stats',
                'label'        => 'Stats',
                'name'         => 'stats',
                'type'         => 'repeater',
                'layout'       => 'table',
                'button_label' => 'Add stat',
                'sub_fields'   => [
                    [
                        'key'          => 'field_hs_stat_title',
                        'label'        => 'Title',
                        'name'         => 'title',
                        'type'         => 'text',
                        'instructions' => 'The big number, e.g. "15.000+", "98%" or "24u".',
                        'wrapper'      => ['width' => '40'],
                    ],
                    [
                        'key'          => 'field_hs_stat_subtitle',
                        'label'        => 'Subtitle',
                        'name'         => 'subtitle',
                        'type'         => 'text',
                        'instructions' => 'The label under the number, e.g. "Actieve vacatures".',
                        'wrapper'      => ['width' => '60'],
                    ],
                ],
            ],
        ],
        'location' => [
            [['param' => 'block', 'operator' => '==', 'value' => 'acf/highlights-stats-block']],
        ],
        'active' => true,
    ]);
});
