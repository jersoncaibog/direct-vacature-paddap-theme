<?php

function pd_job_application_form(array $args = []): void {
    $label           = $args['label']           ?? '';
    $heading         = $args['heading']         ?? '';
    $subheading      = $args['subheading']      ?? '';
    $privacy_url     = $args['privacy_url']     ?? '#';
    $submit_label    = $args['submit_label']    ?? 'Versturen';
    $container_class = $args['container_class'] ?? '';

    $uid = uniqid('jaf_');
    ?>
    <div class="job-application-form <?php echo esc_attr($container_class); ?>">

        <?php pd_heading_block([
            'label'           => $label,
            'heading'         => $heading,
            'subheading'      => $subheading,
            'label_class'     => 'text-black',
            'heading_class'   => 'text-black',
            'subheading_class' => 'text-black font-regular leading-normal max-w-82.5 w-full',
        ]); ?>

        <form class="mt-10 flex flex-col gap-7.5" action="#" method="post" enctype="multipart/form-data">

            <div class="grid grid-cols-2 gap-5">
                <input type="text" name="voornaam" placeholder="Voornaam" class="form-input" required>
                <input type="text" name="achternaam" placeholder="Achternaam" class="form-input" required>
            </div>

            <div class="grid grid-cols-2 gap-5">
                <input type="email" name="email" placeholder="E-mail" class="form-input" required>
                <input type="tel" name="mobiel" placeholder="Mobiel" class="form-input">
            </div>

            <label class="form-file">
                <span class="shrink-0 btn--dark text-white h-8 rounded-sm text-sm px-6 bg-dark grid place-items-center">Bestand kiezen</span>
                <input type="file" name="cv" class="sr-only" accept=".pdf,.doc,.docx" data-file-input>
                <span class="text-muted text-base" data-file-label>Upload je cv hier</span>
            </label>

            <textarea name="motivatie" placeholder="Motivatie (optioneel)" class="form-textarea"></textarea>

            <div class="form-footer flex flex-col gap-4">
                <?php
                $privacy_link = '<a href="' . esc_url($privacy_url) . '" class="text-black underline! hover:text-green transition-colors duration-(--duration-fast) ease-(--ease)">privacy voorwaarden</a>';
                pd_form_checkbox([
                    'id'          => $uid . '_privacy',
                    'name'        => 'privacy',
                    'required'    => true,
                    'label_class' => 'text-black font-medium',
                    'label'       => 'Hierbij ga je akkoord met de ' . $privacy_link,
                ]); ?>

                <button type="submit" class="btn btn--primary btn--dark self-start">
                    <?php echo esc_html($submit_label); ?>
                </button>
            </div>

        </form>

    </div>
    <?php
}
