<?php

/**
 * Recruiter taxonomy admin behaviour.
 *
 * Recruiters are identified by their `first_name` + `last_name` ACF fields, not
 * the core taxonomy "Name"/"Slug" (which WordPress requires at the DB level but
 * we don't want editors to manage). So we:
 *   1. Hide the core Name + Slug fields on recruiter term screens.
 *   2. Auto-build the term name from First + Last on save.
 *   3. Set the term slug to the term ID (recruiters are referenced by ID, never slug).
 */

defined('ABSPATH') || exit;

/**
 * Sync a recruiter term's core name (from first + last) and slug (= term ID).
 * Shared by the save hook and the seed so behaviour is identical.
 */
function sp_recruiter_sync_name_slug(int $term_id): void {
    $term = get_term($term_id, 'recruiter');
    if (!$term || is_wp_error($term)) return;

    $first = get_field('first_name', $term) ?: '';
    $last  = get_field('last_name',  $term) ?: '';
    $full  = trim($first . ' ' . $last);

    wp_update_term($term_id, 'recruiter', [
        'name' => $full !== '' ? $full : 'Recruiter',
        'slug' => (string) $term_id,
    ]);
}

// After ACF saves a recruiter term, normalise its name + slug.
add_action('acf/save_post', function ($post_id) {
    if (!is_string($post_id) || strpos($post_id, 'term_') !== 0) return;
    $term_id = (int) substr($post_id, 5);
    $term    = get_term($term_id);
    if (!$term || is_wp_error($term) || $term->taxonomy !== 'recruiter') return;
    sp_recruiter_sync_name_slug($term_id);
}, 20);

// Server-side safety net: if the core Name arrives empty (e.g. JS disabled),
// build it from the submitted ACF first/last values so term creation succeeds.
add_filter('pre_insert_term', function ($term, $taxonomy) {
    if ($taxonomy !== 'recruiter' || is_wp_error($term)) return $term;
    if (is_string($term) && trim($term) !== '') return $term;

    $acf   = $_POST['acf'] ?? [];
    $first = sanitize_text_field($acf['field_recruiter_first_name'] ?? '');
    $last  = sanitize_text_field($acf['field_recruiter_last_name']  ?? '');
    $full  = trim($first . ' ' . $last);

    return $full !== '' ? $full : $term;
}, 10, 2);

// Hide the core Name + Slug fields on recruiter term screens.
add_action('admin_head', function () {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || $screen->taxonomy !== 'recruiter') return;
    echo '<style>.term-name-wrap,.term-slug-wrap{display:none !important;}</style>';
});

// Mirror first + last into the core Name field on submit so WordPress (which
// requires a name) can create/update the term without the editor touching it.
add_action('admin_footer', function () {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || $screen->taxonomy !== 'recruiter') return;
    ?>
    <script>
    (function ($) {
        function fullName() {
            var first = ($('.acf-field[data-name="first_name"] input').val() || '').trim();
            var last  = ($('.acf-field[data-name="last_name"]  input').val() || '').trim();
            return (first + ' ' + last).trim() || 'Recruiter';
        }
        $('#addtag').on('submit',  function () { $('#tag-name').val(fullName()); });
        $('#edittag').on('submit', function () { $('#name').val(fullName()); });
    })(jQuery);
    </script>
    <?php
});
