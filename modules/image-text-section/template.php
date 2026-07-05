<?php

$label         = get_field('label')          ?: '';
$heading       = trim(get_field('heading') ?: '');
$subheading    = get_field('subheading')     ?: '';
$image           = get_field('image')           ?: '';
$image_width     = get_field('image_width')     ?: '';
$image_height    = get_field('image_height')    ?: '';
$cta_label     = get_field('cta_label')      ?: '';
$cta_url       = get_field('cta_url')        ?: '';
$cta_2_label   = get_field('cta_2_label')    ?: '';
$cta_2_url     = get_field('cta_2_url')      ?: '';
$no_shadow         = (bool) get_field('no_shadow');
$reversed          = get_field('reversed')         ?: false;
$text_side_width   = get_field('text_side_width')  ?: '';
$text_color    = get_field('text_color')     ?: 'black';

$spacings = get_field('spacings') ?: [];
$pt       = ($spacings['padding_top']    ?? 1) ? 'pt-30' : 'pt-0';
// On mobile always ensure at least pb-20 so blocks don't run flush together,
// even when the admin has disabled bottom padding for the desktop layout.
$pb       = ($spacings['padding_bottom'] ?? 1) ? 'pb-30' : 'pb-20 lg:pb-0';

$content_pt = get_field('content_pt') ?: '';
$content_pb = get_field('content_pb') ?: '';
$content_pl = get_field('content_pl') ?: '';
$content_pr = get_field('content_pr') ?: '';
$margin_top    = get_field('margin_top')    ?: '';
$margin_bottom = get_field('margin_bottom') ?: '';

$section_style = '';
if ($margin_top)    $section_style .= 'margin-top:'    . (int) $margin_top    . 'px;';
if ($margin_bottom) $section_style .= 'margin-bottom:' . (int) $margin_bottom . 'px;';

$inner_style = '';
if ($content_pt) $inner_style .= 'padding-top:'    . (int) $content_pt . 'px;';
if ($content_pb) $inner_style .= 'padding-bottom:' . (int) $content_pb . 'px;';
if ($content_pl) $inner_style .= 'padding-left:'   . (int) $content_pl . 'px;';
if ($content_pr) $inner_style .= 'padding-right:'  . (int) $content_pr . 'px;';

$is_white      = $text_color === 'white';
$label_class   = $is_white ? 'text-white' : '';
$heading_class = $is_white ? 'text-white' : 'text-primary';
$text_class    = $is_white ? 'text-white' : '';

?>

<section class="image-text-section bg-cream overflow-x-hidden lg:overflow-x-visible"<?php if ($section_style) : ?> style="<?= $section_style ?>"<?php endif; ?>>
    <div class="container container--md">
        <div class="container__inner <?= $pt ?> <?= $pb ?>">
            <!-- Mobile: image on top, content below (flex-col-reverse flips DOM order: text → image). Desktop: side-by-side, $reversed swaps left/right. -->
            <div class="flex flex-col-reverse <?php echo $reversed ? 'lg:flex-row-reverse' : 'lg:flex-row'; ?> gap-10 lg:gap-31.25 items-center z-10 relative<?php echo $image ? ' its--single-image' : ''; ?>">

                <!-- Text side -->
                <?php
                    $text_side_style = $inner_style;
                    // Store the custom width as a CSS variable instead of setting width directly.
                    // The stylesheet reads --its-text-w at lg+ only, so mobile always stays w-full.
                    if ($text_side_width) $text_side_style .= '--its-text-w:' . (int) $text_side_width . 'px;';
                ?>
                <div class="w-full lg:w-142.5 its-text-side shrink-0 flex flex-col relative"<?php if ($text_side_style) : ?> style="<?= $text_side_style ?>"<?php endif; ?>>

                    <?php if ($label) : ?>
                        <span class="its-label"><?= esc_html($label) ?></span>
                    <?php endif; ?>

                    <?php if ($heading) : ?>
                        <div class="flex flex-col" style="width:fit-content;">
                            <h2 class="its-heading m-0 whitespace-pre-line"><?= esc_html($heading) ?></h2>
                            <div class="its-underline bg-dark"></div>
                        </div>
                    <?php endif; ?>

                    <?php if ($subheading) : ?>
                        <p class="its-body m-0"><?= nl2br(esc_html($subheading)) ?></p>
                    <?php endif; ?>

                    <?php if ($cta_label || $cta_2_label) : ?>
                        <div class="its-btn-group">
                            <?php if ($cta_label) : ?>
                                <a href="<?= esc_url($cta_url ?: '#') ?>" class="btn btn--primary">
                                    <?= esc_html($cta_label) ?>
                                </a>
                            <?php endif; ?>
                            <?php if ($cta_2_label) : ?>
                                <a href="<?= esc_url($cta_2_url ?: '#') ?>" class="btn its-btn-secondary">
                                    <?= esc_html($cta_2_label) ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- Image side -->
                <?php if ($image) : ?>
                    <div class="its-images its-images--single">
                        <img src="<?php echo esc_url($image); ?>" alt="" class="its-images__single-img<?php echo $no_shadow ? ' its-images__single-img--no-shadow' : ''; ?>">
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>
