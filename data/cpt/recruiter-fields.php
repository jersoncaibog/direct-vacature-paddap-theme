<?php

/**
 * Extra fields for Recruiter taxonomy terms.
 * The recruiter's display name is the term name; these add role/contact/photo.
 */
add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) return;

    acf_add_local_field_group([
        'key'    => 'group_recruiter_details',
        'title'  => 'Recruiter Details',
        'fields' => [
            [
                'key'     => 'field_recruiter_first_name',
                'label'   => 'First Name',
                'name'    => 'first_name',
                'type'    => 'text',
                'wrapper' => ['width' => '50'],
            ],
            [
                'key'     => 'field_recruiter_last_name',
                'label'   => 'Last Name',
                'name'    => 'last_name',
                'type'    => 'text',
                'wrapper' => ['width' => '50'],
            ],
            [
                'key'   => 'field_recruiter_role',
                'label' => 'Role',
                'name'  => 'role',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_recruiter_phone',
                'label' => 'Phone',
                'name'  => 'phone',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_recruiter_email',
                'label' => 'Email',
                'name'  => 'email',
                'type'  => 'email',
            ],
            [
                'key'           => 'field_recruiter_photo',
                'label'         => 'Photo',
                'name'          => 'photo',
                'type'          => 'image',
                'return_format' => 'url',
                'preview_size'  => 'medium',
            ],
        ],
        'location' => [
            [
                [
                    'param'    => 'taxonomy',
                    'operator' => '==',
                    'value'    => 'recruiter',
                ],
            ],
        ],
        'position'        => 'normal',
        'label_placement' => 'top',
        'active'          => true,
    ]);
});
