<?php

$label        = get_field('label')        ?: '';
$heading      = get_field('heading')      ?: '';
$subheading   = get_field('subheading')   ?: '';
$submit_label = get_field('submit_label') ?: 'Verstuur sollicitatie';
$form_id      = (int) (get_field('form_id') ?: 3);
$bg_color     = get_field('bg_color')     ?: '';
$theme_color  = get_field('theme_color')  ?: 'dark';
$spacings     = get_field('spacings')     ?: [];
$pt           = ($spacings['padding_top']    ?? 1) ? 'pt-40' : 'pt-0';
$pb           = ($spacings['padding_bottom'] ?? 1) ? 'pb-40' : 'pb-0';

$theme_map     = ['dark' => 'var(--color-dark)', 'green' => 'var(--color-green)'];
$theme_css_val = $theme_map[$theme_color] ?? 'var(--color-dark)';

$section_style = '--oa-theme:' . $theme_css_val . ';';
if ($bg_color) $section_style .= 'background-color:' . esc_attr($bg_color) . ';';

$dot_style = 'background-color:' . $theme_css_val . ';';

?>

<section class="open-application relative overflow-hidden" style="<?= $section_style ?>">

    <div class="container container--lg relative">
        <div class="container__inner <?= $pt ?> <?= $pb ?>">
            <div class="flex flex-col lg:flex-row items-start gap-10 lg:gap-20">

                <div class="open-application__content flex flex-col gap-9 w-full">
                    <?php pd_heading_block([
                        'label'            => $label,
                        'dot_style'        => $dot_style,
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
                    echo do_shortcode('[gravityform id="' . $form_id . '" title="false" ajax="true"]');
                    ?>
                </div>

            </div>
        </div>
    </div>

</section>
