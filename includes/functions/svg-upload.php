<?php

/* ─────────────────────────────────────────────────────────────────────────
   Allow SVG uploads (administrators only).

   WordPress blocks SVG by default because SVGs can carry scripts. We only
   permit them for users who can `manage_options`, and we correct the mime
   detection so the media library accepts the file.

   NOTE: This does NOT sanitize the SVG. Only upload SVGs from trusted
   sources. For untrusted input, add a sanitizer (e.g. enshrined/svg-sanitize).
   ───────────────────────────────────────────────────────────────────────── */

add_filter('upload_mimes', function ($mimes) {
    if (current_user_can('manage_options')) {
        $mimes['svg']  = 'image/svg+xml';
        $mimes['svgz'] = 'image/svg+xml';
    }
    return $mimes;
});

// WordPress re-checks the real file contents and can report SVG as a non-image
// (text/plain), rejecting the upload. Trust the .svg extension for admins.
add_filter('wp_check_filetype_and_ext', function ($data, $file, $filename, $mimes) {
    if (!current_user_can('manage_options')) return $data;

    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    if ($ext === 'svg' || $ext === 'svgz') {
        $data['ext']  = $ext;
        $data['type'] = 'image/svg+xml';
    }
    return $data;
}, 10, 4);

/**
 * Inline an uploaded SVG's markup so its strokes/fills can be styled via CSS
 * (stroke-width, currentColor, hover, etc.) — impossible with <img>.
 * Pass an ACF image array or an attachment ID. Returns '' if not an SVG.
 */
function pd_svg_inline($icon): string {
    $id = is_array($icon) ? (int) ($icon['ID'] ?? 0) : (int) $icon;
    if (!$id) return '';
    if (get_post_mime_type($id) !== 'image/svg+xml') return '';

    $path = get_attached_file($id);
    if (!$path || !file_exists($path)) return '';

    $svg = file_get_contents($path);
    return $svg ?: '';
}

// Render a sensible thumbnail/preview for SVGs in the media library grid.
add_filter('wp_prepare_attachment_for_js', function ($response, $attachment) {
    if (($response['mime'] ?? '') === 'image/svg+xml') {
        $url = wp_get_attachment_url($attachment->ID);
        $response['icon'] = $url;
        $response['sizes'] = [
            'full' => ['url' => $url, 'width' => 150, 'height' => 150, 'orientation' => 'portrait'],
        ];
    }
    return $response;
}, 10, 2);
