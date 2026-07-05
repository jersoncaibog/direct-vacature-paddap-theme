<?php

/**
 * Open Sollicitatie CTA banner. Used by the standalone block and as the
 * fallback shown when no recent/related vacatures are available.
 */
function pd_open_sollicitatie_cta(array $args = []): void {
    $label      = $args['label']      ?? '';
    $heading    = $args['heading']    ?? '';
    $subheading = $args['subheading'] ?? '';
    $btn_label  = ($args['button_label'] ?? '') ?: 'Open sollicitatie';
    $btn_url    = ($args['button_url']   ?? '') ?: '/open-sollicitatie';
    $section_bg = ($args['section_bg'] ?? '') ?: '#ffffff';
    $inner_bg   = ($args['inner_bg']   ?? '') ?: '#ffffff';
    ?>
    <section class="open-sollicitatie-cta-section container container--lg pt-32 pb-32" style="background-color: <?= esc_attr($section_bg) ?>;">
        <div class="container__inner">
            <div class="rounded-lg flex flex-col items-center text-center px-7.5 py-20" style="background-color: <?= esc_attr($inner_bg) ?>;">

                <?php pd_heading_block([
                    'label'            => $label,
                    'heading'          => $heading,
                    'subheading'       => $subheading,
                    'centered'         => true,
                    'label_class'      => 'text-white',
                    'heading_class'    => 'max-w-[690px] text-white',
                    'subheading_class' => 'max-w-[510px] text-white',
                    'container_class'   => 'mx-auto',
                ]); ?>

                <a href="<?= esc_url($btn_url) ?>" class="btn btn--primary btn--green mt-10"><?= esc_html($btn_label) ?></a>

            </div>
        </div>
    </section>
    <?php
}
