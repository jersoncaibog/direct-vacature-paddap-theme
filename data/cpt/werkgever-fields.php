<?php

add_action('acf/save_post', function ($post_id) {
    if (get_post_type($post_id) !== 'werkgever') return;
    $title = get_field('title', $post_id);
    if ($title) {
        remove_action('acf/save_post', __FUNCTION__);
        wp_update_post(['ID' => $post_id, 'post_title' => $title]);
    }
}, 20);

add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) return;

    acf_add_local_field_group([
        'key'    => 'group_werkgever_details',
        'title'  => 'Werkgever Details',
        'fields' => [

            /* ── Image ─────────────────────────────────────────────── */
            [
                'key'           => 'field_wg_image',
                'label'         => 'Image',
                'name'          => 'image',
                'type'          => 'image',
                'instructions'  => 'Used on the werkgevers overview card and the detail page image + text section.',
                'return_format' => 'array',
                'preview_size'  => 'medium',
            ],

            /* ── Title (becomes the post title) ─────────────────────── */
            [
                'key'   => 'field_wg_title',
                'label' => 'Title',
                'name'  => 'title',
                'type'  => 'text',
            ],

            /* ── Short description (overview card) ───────────────────── */
            [
                'key'   => 'field_wg_excerpt',
                'label' => 'Short Description',
                'name'  => 'excerpt',
                'type'  => 'textarea',
                'rows'  => 3,
            ],

            /* ── Tagline (detail page hero subheading) ────────────────── */
            [
                'key'   => 'field_wg_tagline',
                'label' => 'Tagline',
                'name'  => 'tagline',
                'type'  => 'textarea',
                'rows'  => 2,
            ],

            /* ── About (detail page rich text body) ───────────────────── */
            [
                'key'          => 'field_wg_about',
                'label'        => 'About',
                'name'         => 'about',
                'type'         => 'wysiwyg',
                'tabs'         => 'all',
                'toolbar'      => 'full',
                'media_upload' => 0,
            ],

            /* ── Bedrijfsinformatie ───────────────────────────────────── */
            [
                'key'   => 'field_wg_location',
                'label' => 'Location',
                'name'  => 'location',
                'type'  => 'text',
                'placeholder' => 'e.g. Amsterdam, Nederland',
                'wrapper' => ['width' => '33'],
            ],
            [
                'key'   => 'field_wg_company_size',
                'label' => 'Company Size',
                'name'  => 'company_size',
                'type'  => 'text',
                'placeholder' => 'e.g. 500+ werknemers',
                'wrapper' => ['width' => '33'],
            ],
            [
                'key'   => 'field_wg_website',
                'label' => 'Website',
                'name'  => 'website',
                'type'  => 'url',
                'wrapper' => ['width' => '34'],
            ],

        ],
        'location' => [
            [
                [
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'werkgever',
                ],
            ],
        ],
        'position'        => 'normal',
        'label_placement' => 'top',
        'active'          => true,
    ]);
});
