<?php

// Card Grid — icon badge + title + description cards on a cream section.

$cards  = get_field('cards') ?: [];
$center = (bool) get_field('center_content');

// Column count → literal grid classes (kept literal so Tailwind can scan them).
$columns    = get_field('columns') ?: '5';
$col_classes = [
    '3' => 'grid-cols-2 md:grid-cols-3',
    '4' => 'grid-cols-2 md:grid-cols-4',
    '5' => 'grid-cols-2 md:grid-cols-3 lg:grid-cols-5',
    '6' => 'grid-cols-2 md:grid-cols-3 lg:grid-cols-6',
][$columns] ?? 'grid-cols-2 md:grid-cols-3 lg:grid-cols-5';

// Optional padding overrides. When set, the inline style beats the default
// pt-30/pb-30 (120px) utilities; when empty, the defaults stand.
$padding_top    = get_field('padding_top');
$padding_bottom = get_field('padding_bottom');
$pad_style = '';
if ($padding_top !== '' && $padding_top !== null)       $pad_style .= 'padding-top:' . (int) $padding_top . 'px;';
if ($padding_bottom !== '' && $padding_bottom !== null) $pad_style .= 'padding-bottom:' . (int) $padding_bottom . 'px;';

// Fallback cards so the editor preview is not blank.
if (empty($cards)) {
    $cards = array_fill(0, 5, [
        'icon' => null, 'icon_svg' => '', 'title' => 'Titel', 'description' => 'Beschrijving', 'link' => null,
    ]);
}

/**
 * Resolve a card's icon to ready-to-print markup.
 * Pasted SVG wins over the uploaded image.
 */
$resolve_icon = function (array $card): string {
    $pasted = trim($card['icon_svg'] ?? '');
    if ($pasted !== '') {
        return $pasted; // trusted admin input, same as uploaded-SVG output
    }

    $icon = $card['icon'] ?? null;
    if (!is_array($icon)) {
        return '';
    }

    $is_svg = ($icon['mime_type'] ?? $icon['subtype'] ?? '') === 'svg+xml'
        || str_ends_with(strtolower($icon['url'] ?? ''), '.svg');

    if ($is_svg && function_exists('pd_svg_inline')) {
        return pd_svg_inline($icon);
    }

    $url = $icon['url'] ?? '';
    if ($url) {
        return '<img src="' . esc_url($url) . '" alt="' . esc_attr($icon['alt'] ?? '') . '" class="w-6 h-6 object-contain">';
    }

    return '';
};

?>

<section class="bg-cream">
    <div class="container container--lg">
        <div class="container__inner pt-30 pb-30"<?php echo $pad_style ? ' style="' . esc_attr($pad_style) . '"' : ''; ?>>
            <div class="grid <?php echo $col_classes; ?> gap-4.25">
                <?php foreach ($cards as $card) :
                    $link = $card['link'] ?? null;
                    pd_card([
                        'icon_html'   => $resolve_icon($card),
                        'title'       => $card['title']       ?? '',
                        'description' => $card['description'] ?? '',
                        'url'         => is_array($link) ? ($link['url'] ?? '') : '',
                        'center'      => $center,
                    ]);
                endforeach; ?>
            </div>
        </div>
    </div>
</section>
