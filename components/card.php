<?php

/**
 * Card for the Card Grid module — icon badge + title + description.
 *
 * Pure renderer: the caller resolves the icon markup and passes ready-to-print
 * values. Each part (icon / title / description) renders only when non-empty.
 *
 * @param array $args {
 *     @type string $icon_html   Resolved <svg>… or <img …> markup (trusted). '' → no badge.
 *     @type string $title       Optional heading.
 *     @type string $description Optional supporting subtext (may be multi-line).
 *     @type string $url         Optional; when set the whole card is a link.
 *     @type bool   $center      Center-align the icon, title and description.
 * }
 */
function pd_card(array $args = []): void {
    $icon_html   = $args['icon_html']   ?? '';
    $title       = $args['title']       ?? '';
    $description = $args['description'] ?? '';
    $url         = $args['url']         ?? '';
    $center      = !empty($args['center']);

    $is_link   = $url !== '';
    $tag       = $is_link ? 'a' : 'div';
    $link_attr = $is_link ? ' href="' . esc_url($url) . '"' : '';
    $hover     = $is_link ? ' transition-shadow duration-150 hover:shadow-lg' : '';
    $align     = $center ? ' items-center text-center' : '';
    ?>
    <<?php echo $tag . $link_attr; ?> class="card-grid__card bg-white border border-black/8 rounded-2xl p-6.25 flex flex-col<?php echo $align . $hover; ?>">
        <?php if ($icon_html) : ?>
            <span class="card-grid__icon w-12 h-12 rounded-[20px] bg-mist text-green-dark flex items-center justify-center shrink-0">
                <?php echo $icon_html; ?>
            </span>
        <?php endif; ?>
        <?php if ($title) : ?>
            <h3 class="mt-4 text-base font-medium text-dark tracking-[-0.31px]"><?php echo esc_html($title); ?></h3>
        <?php endif; ?>
        <?php if ($description) : ?>
            <p class="mt-1 text-sm font-medium text-gray tracking-[-0.15px]"><?php echo nl2br(esc_html($description)); ?></p>
        <?php endif; ?>
    </<?php echo $tag; ?>>
    <?php
}
