<?php

add_action('acf/save_post', function ($post_id) {
    if (get_post_type($post_id) !== 'content') return;
    $title = get_field('title', $post_id);
    if ($title) {
        remove_action('acf/save_post', __FUNCTION__);
        wp_update_post(['ID' => $post_id, 'post_title' => $title]);
    }
}, 20);

add_action('acf/include_fields', function () {
    if (!function_exists('acf_add_local_field_group')) return;

    acf_add_local_field_group([
        'key'    => 'group_content_details',
        'title'  => 'Content Details',
        'fields' => [

            /* ── Image ─────────────────────────────────────────────── */
            [
                'key'           => 'field_cp_image',
                'label'         => 'Image',
                'name'          => 'image',
                'type'          => 'image',
                'return_format' => 'array',
                'preview_size'  => 'medium',
            ],

            /* ── Title (becomes the post title) ─────────────────────────
               For Case items this is the descriptive line shown under the
               Opdrachtgever heading; for other items it's the card headline. */
            [
                'key'   => 'field_cp_title',
                'label' => 'Title',
                'name'  => 'title',
                'type'  => 'text',
            ],

            /* ── Date ───────────────────────────────────────────────── */
            [
                'key'            => 'field_cp_date',
                'label'          => 'Date',
                'name'           => 'date',
                'type'           => 'date_picker',
                'display_format' => 'd/m/Y',
                'return_format'  => 'd/m/Y',
                'first_day'      => 1,
            ],

            /* ── Opdrachtgever ──────────────────────────────────────────
               Shown as the big card heading for Case items (e.g. "INTERMAX").
               Category is now the "Categorieën" taxonomy (sidebar metabox),
               which ACF conditional logic can't key off — so this field is
               always shown; only fill it in for Case items. */
            [
                'key'   => 'field_cp_opdrachtgever',
                'label' => 'Opdrachtgever',
                'name'  => 'opdrachtgever',
                'type'  => 'text',
                'instructions' => 'Alleen invullen voor Case items — naam van de opdrachtgever, getoond als grote titel op de case-kaart.',
            ],

            /* ── Introduction paragraph ─────────────────────────────────
               Intro text shown at the top of the content detail page. */
            [
                'key'   => 'field_cp_introduction',
                'label' => 'Introduction paragraph',
                'name'  => 'introduction',
                'type'  => 'textarea',
                'rows'  => 4,
            ],

            /* ── Content (rich text) ─────────────────────────────────── */
            [
                'key'          => 'field_cp_content',
                'label'        => 'Content',
                'name'         => 'content',
                'type'         => 'wysiwyg',
                'instructions' => 'Gebruik H2/H3 voor tussenkopjes en de bulletlijst-knop voor opsommingen.',
                'tabs'         => 'all',
                'toolbar'      => 'full',
                'media_upload' => 0,
            ],

        ],
        'location' => [
            [
                [
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'content',
                ],
            ],
        ],
        'position'        => 'normal',
        'label_placement' => 'top',
        'active'          => true,
    ]);
});
