<?php

add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) return;

    acf_add_local_field_group([
        'key'    => 'group_job_application',
        'title'  => 'Block - Job Application',
        'fields' => [
            [
                'key'        => 'field_ja_spacings',
                'label'      => 'Spacings',
                'name'       => 'spacings',
                'type'       => 'group',
                'layout'     => 'row',
                'sub_fields' => [
                    [
                        'key'           => 'field_ja_spacing_pt',
                        'label'         => 'Padding Top',
                        'name'          => 'padding_top',
                        'type'          => 'true_false',
                        'default_value' => 1,
                        'ui'            => 1,
                    ],
                    [
                        'key'           => 'field_ja_spacing_pb',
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
                    'value'    => 'acf/job-application-block',
                ],
            ],
        ],
        'active' => true,
    ]);
});
