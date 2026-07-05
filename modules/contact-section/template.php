<?php

$label            = get_field('label')           ?: '';
$heading_centered = (bool) (get_field('heading_centered') ?? false);
$heading          = get_field('heading')          ?: '';
$subheading       = get_field('subheading')       ?: '';
$submit_label     = get_field('submit_label')     ?: 'Versturen';
$form_id          = (int) (get_field('form_id')   ?: 1);
$bg_color         = get_field('bg_color')         ?: '';
$theme_color      = get_field('theme_color')      ?: 'green';
$spacings         = get_field('spacings')         ?: [];
$pt               = ($spacings['padding_top']    ?? 1) ? 'pt-40' : 'pt-0';
$pb               = ($spacings['padding_bottom'] ?? 1) ? 'pb-40' : 'pb-0';

$theme_map     = ['green' => 'var(--color-green)', 'dark' => 'var(--color-dark)'];
$theme_css_val = $theme_map[$theme_color] ?? 'var(--color-green)';

$section_style = '--cs-theme:' . $theme_css_val . ';';
if ($bg_color) $section_style .= 'background-color:' . esc_attr($bg_color) . ';';

$dot_style = 'background-color:' . $theme_css_val . ';';

?>

<section class="contact-section relative overflow-hidden" style="<?= $section_style ?>">

    <div class="container container--lg relative">
        <div class="container__inner <?= $pt ?> <?= $pb ?>">
            <div class="flex flex-col lg:flex-row items-center gap-10 lg:gap-32">

                <div class="contact-section__content flex flex-col gap-9">
                    <?php pd_heading_block([
                        'label'            => $label,
                        'dot_style'        => $dot_style,
                        'centered'         => $heading_centered,
                        'heading'          => $heading,
                        'subheading'       => $subheading,
                        'subheading_class' => 'max-w-96',
                    ]); ?>

                    <?php
                    add_filter('gform_pre_render', function ($form) use ($form_id, $submit_label) {
                        if ((int) $form['id'] === (int) $form_id) {
                            $form['button']['text'] = $submit_label;
                        }
                        return $form;
                    });
                    echo do_shortcode('[gravityform id="' . $form_id . '" title="false"]');
                    ?>
                </div>

            </div>
        </div>
    </div>

</section>
