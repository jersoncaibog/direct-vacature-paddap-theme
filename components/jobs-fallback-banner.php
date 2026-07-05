<?php

/**
 * Jobs fallback banner. Shown on single vacancy pages when there are no
 * recent or related vacatures to display. Configured in Site Settings.
 */
function pd_jobs_fallback_banner(array $args = []): void {
    $image          = $args['image']          ?? '';
    $label          = $args['label']          ?? '';
    $heading        = $args['heading']        ?? '';
    $description    = $args['description']    ?? '';
    $cta_label      = ($args['cta_label']     ?? '') ?: 'Open sollicitatie';
    $cta_url        = ($args['cta_url']       ?? '') ?: '/open-sollicitatie';
    $section_height = (int) (($args['section_height'] ?? 0) ?: 500);
    ?>
    <section class="jobs-fallback-banner container container--lg my-30">
        <div class="container__inner">
            <div class="relative overflow-hidden" style="min-height: <?= esc_attr($section_height) ?>px;">

                <?php if ($image) : ?>
                    <img src="<?= esc_url($image) ?>"
                         alt="<?= esc_attr($heading) ?>"
                         class="absolute inset-0 w-full h-full object-cover">
                <?php endif; ?>

                <div class="absolute inset-0 bg-black/40"></div>

                <div class="relative flex flex-col items-center justify-center text-center px-8 py-16" style="min-height: <?= esc_attr($section_height) ?>px;">

                    <?php pd_heading_block([
                        'label'           => $label,
                        'heading'         => $heading,
                        'dot_color'       => 'white',
                        'centered'        => true,
                        'container_style' => 'color: var(--color-white); position: relative; z-index: 0;',
                        'container_class' => 'max-w-[500px] mx-auto',
                    ]); ?>

                    <?php if ($description) : ?>
                        <p class="text-white text-sm leading-snug mt-6 max-w-[600px]"><?= nl2br(esc_html($description)) ?></p>
                    <?php endif; ?>

                    <?php if ($cta_label) : ?>
                        <a href="<?= esc_url($cta_url) ?>"
                           class="btn btn--primary btn--white mt-10">
                            <?= esc_html($cta_label) ?>
                        </a>
                    <?php endif; ?>

                </div>

            </div>
        </div>
    </section>
    <?php
}
