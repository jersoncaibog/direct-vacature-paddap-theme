<?php

$spacings = get_field('spacings') ?: [];
$pt       = ($spacings['padding_top']    ?? 1) ? 'pt-15 lg:pt-25' : '';
$pb       = ($spacings['padding_bottom'] ?? 1) ? 'pb-15 lg:pb-25' : '';

/* ── Editable copy from Site Settings → Job Details Page Settings ─ */
$jdps     = get_field('job_details_page', 'option') ?: [];
$jdps_app = is_array($jdps['application_section'] ?? null) ? $jdps['application_section'] : [];

$theme_color_key = (string) ($jdps['theme_color'] ?? 'green');
$theme_color_map = ['green' => 'var(--color-green)', 'dark' => 'var(--color-dark)'];
$theme_color     = $theme_color_map[$theme_color_key] ?? 'var(--color-green)';

$app_label      = ($jdps_app['label']      ?? '') ?: 'Benieuwd?';
$app_heading    = ($jdps_app['heading']    ?? '') ?: 'Solliciteer direct';
$app_subheading = ($jdps_app['subheading'] ?? '') ?: 'Vul het formulier in en we nemen zo snel mogelijk contact met je op!';
$form_id        = (int) ($jdps_app['form_id'] ?? 0) ?: 2;
$submit_label   = ($jdps_app['submit_label'] ?? '') ?: 'Verstuur sollicitatie';

/* ── Theme color helpers ─────────────────────────────────────────── */
$dot_style = 'background-color:' . $theme_color . ';';

?>

<section id="job-application" class="job-application-section bg-white container container--md" style="--ja-theme: <?= esc_attr($theme_color) ?>">
    <div class="container__inner <?= $pt ?> <?= $pb ?>">
        <div class="w-full">
            <?php pd_heading_block([
                'label'            => $app_label,
                'heading'          => $app_heading,
                'subheading'       => $app_subheading,
                'label_class'      => 'text-black',
                'heading_class'    => 'text-black',
                'subheading_class' => 'text-black font-regular leading-normal max-w-82.5 w-full',
                'dot_style'        => $dot_style,
            ]); ?>

            <div class="mt-10">
                <?php
                add_filter('gform_pre_render', function ($form) use ($form_id, $submit_label) {
                    if ((int) $form['id'] === (int) $form_id) {
                        $form['button']['text'] = $submit_label;
                    }
                    return $form;
                });
                echo do_shortcode('[gravityform id="' . $form_id . '" title="false" ajax="true"]');
                ?>
            </div>
        </div>
    </div>
</section>
