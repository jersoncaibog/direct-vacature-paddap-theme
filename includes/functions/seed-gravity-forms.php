<?php

/*
 * Gravity Forms — code-managed forms.
 *
 * Two entry points share the same idempotent seeder:
 *   1. Theme (re)activation — fires automatically via after_switch_theme.
 *   2. Manual run — Tools → Seed Forms in wp-admin.
 *
 * Forms are matched by title (the canonical key). If a form with that title
 * already exists, it gets updated in place (preserving its existing ID so all
 * references in Site Settings keep working). Otherwise a new form is created.
 */

/**
 * Canonical definitions of every form the theme manages in code.
 * Edit this array to change/add forms; re-run the seed (or reactivate the
 * theme) to apply the changes.
 *
 * @return array[]  Each entry is a Gravity Forms form array.
 */
function pd_gf_form_definitions(): array {
    return [

        /* ─────────────────────────────────────────────────────────────
           1. Contact Form
           Matches Figma "Neem contact op" — Voornaam/Achternaam paired,
           everything else full-width, single column.
           Labels shown (not hidden) — matches the Figma field labels
           with placeholders as example copy.
           ───────────────────────────────────────────────────────────── */
        [
            'title'                => 'Contact Form',
            'description'          => '',
            'labelPlacement'       => 'top_label',
            'subLabelPlacement'    => 'hidden_label',
            'descriptionPlacement' => 'below',
            'cssClass'             => 'pd-form pd-form--contact',
            'fields' => [
                [
                    'id'                   => 1,
                    'type'                 => 'text',
                    'label'                => 'Voornaam',
                    'placeholder'          => 'Jouw voornaam',
                    'isRequired'           => true,
                    'layoutGridColumnSpan' => 6,
                ],
                [
                    'id'                   => 2,
                    'type'                 => 'text',
                    'label'                => 'Achternaam',
                    'placeholder'          => 'Jouw achternaam',
                    'isRequired'           => true,
                    'layoutGridColumnSpan' => 6,
                ],
                [
                    'id'                   => 3,
                    'type'                 => 'email',
                    'label'                => 'E-mail',
                    'placeholder'          => 'jouw@email.nl',
                    'isRequired'           => true,
                    'layoutGridColumnSpan' => 12,
                ],
                [
                    'id'                   => 4,
                    'type'                 => 'phone',
                    'label'                => 'Telefoon',
                    'placeholder'          => '+31 6 12345678',
                    'isRequired'           => false,
                    'layoutGridColumnSpan' => 12,
                ],
                [
                    'id'                   => 5,
                    'type'                 => 'text',
                    'label'                => 'Onderwerp',
                    'isRequired'           => true,
                    'layoutGridColumnSpan' => 12,
                ],
                [
                    'id'                   => 6,
                    'type'                 => 'textarea',
                    'label'                => 'Bericht',
                    'placeholder'          => 'Vertel ons waar we je mee kunnen helpen...',
                    'isRequired'           => true,
                    'layoutGridColumnSpan' => 12,
                ],
            ],
            'button' => ['type' => 'text', 'text' => 'Verstuur bericht'],
        ],

        /* ─────────────────────────────────────────────────────────────
           2. Employer Contact Form
           Matches Figma "Vragen? We helpen je graag" (employer-facing).
           Every field full-width, single column — no pairing.
           ───────────────────────────────────────────────────────────── */
        [
            'title'                => 'Employer Contact Form',
            'description'          => '',
            'labelPlacement'       => 'top_label',
            'subLabelPlacement'    => 'hidden_label',
            'descriptionPlacement' => 'below',
            'cssClass'             => 'pd-form pd-form--employer-contact',
            'fields' => [
                [
                    'id'                   => 1,
                    'type'                 => 'text',
                    'label'                => 'Voornaam',
                    'placeholder'          => 'Jouw voornaam',
                    'isRequired'           => true,
                    'layoutGridColumnSpan' => 12,
                ],
                [
                    'id'                   => 2,
                    'type'                 => 'text',
                    'label'                => 'Bedrijf',
                    'placeholder'          => 'Jouw bedrijf',
                    'isRequired'           => true,
                    'layoutGridColumnSpan' => 12,
                ],
                [
                    'id'                   => 3,
                    'type'                 => 'email',
                    'label'                => 'E-mail',
                    'placeholder'          => 'jouw@bedrijf.nl',
                    'isRequired'           => true,
                    'layoutGridColumnSpan' => 12,
                ],
                [
                    'id'                   => 4,
                    'type'                 => 'phone',
                    'label'                => 'Telefoon',
                    'placeholder'          => '+31 6 12345678',
                    'isRequired'           => true,
                    'layoutGridColumnSpan' => 12,
                ],
                [
                    'id'                   => 5,
                    'type'                 => 'text',
                    'label'                => 'Onderwerp',
                    'isRequired'           => true,
                    'layoutGridColumnSpan' => 12,
                ],
                [
                    'id'                   => 6,
                    'type'                 => 'textarea',
                    'label'                => 'Bericht',
                    'placeholder'          => 'Vertel ons waar we je mee kunnen helpen...',
                    'isRequired'           => false,
                    'layoutGridColumnSpan' => 12,
                ],
            ],
            'button' => ['type' => 'text', 'text' => 'Verstuur bericht'],
        ],

        /* ─────────────────────────────────────────────────────────────
           3. Direct Job Application Form
           Layout: Voornaam | Achternaam  (50/50)
                   E-mail   | Mobiel      (50/50)
                   CV upload              (full)
                   Motivatie (optioneel)  (full)
           ───────────────────────────────────────────────────────────── */
        [
            'title'                => 'Direct Job Application Form',
            'description'          => '',
            'labelPlacement'       => 'hidden_label',
            'subLabelPlacement'    => 'hidden_label',
            'descriptionPlacement' => 'below',
            'cssClass'             => 'pd-form pd-form--job-application',
            'fields' => [
                [
                    'id'                   => 1,
                    'type'                 => 'text',
                    'label'                => 'Voornaam',
                    'placeholder'          => 'Voornaam',
                    'isRequired'           => true,
                    'labelPlacement'       => 'hidden_label',
                    'layoutGridColumnSpan' => 6,
                ],
                [
                    'id'                   => 2,
                    'type'                 => 'text',
                    'label'                => 'Achternaam',
                    'placeholder'          => 'Achternaam',
                    'isRequired'           => true,
                    'labelPlacement'       => 'hidden_label',
                    'layoutGridColumnSpan' => 6,
                ],
                [
                    'id'                   => 3,
                    'type'                 => 'email',
                    'label'                => 'E-mail',
                    'placeholder'          => 'E-mail',
                    'isRequired'           => true,
                    'labelPlacement'       => 'hidden_label',
                    'layoutGridColumnSpan' => 6,
                ],
                [
                    'id'                   => 4,
                    'type'                 => 'phone',
                    'label'                => 'Mobiel',
                    'placeholder'          => 'Mobiel',
                    'isRequired'           => false,
                    'labelPlacement'       => 'hidden_label',
                    'layoutGridColumnSpan' => 6,
                ],
                [
                    'id'                   => 5,
                    'type'                 => 'fileupload',
                    'label'                => 'Upload je cv hier',
                    'isRequired'           => false,
                    'labelPlacement'       => 'hidden_label',
                    'layoutGridColumnSpan' => 12,
                    'allowedExtensions'    => 'pdf,doc,docx',
                    'multipleFiles'        => false,
                    'maxFileSize'          => 10,
                ],
                [
                    'id'                   => 6,
                    'type'                 => 'textarea',
                    'label'                => 'Motivatie',
                    'placeholder'          => 'Motivatie (optioneel)',
                    'isRequired'           => false,
                    'labelPlacement'       => 'hidden_label',
                    'layoutGridColumnSpan' => 12,
                ],
            ],
            'button' => ['type' => 'text', 'text' => 'Verstuur sollicitatie'],
        ],

        /* ─────────────────────────────────────────────────────────────
           4. Open Job Application Form
           Identical fields to Direct Job Application Form.
           ───────────────────────────────────────────────────────────── */
        [
            'title'                => 'Open Job Application Form',
            'description'          => '',
            'labelPlacement'       => 'hidden_label',
            'subLabelPlacement'    => 'hidden_label',
            'descriptionPlacement' => 'below',
            'cssClass'             => 'pd-form pd-form--open-application',
            'fields' => [
                [
                    'id'                   => 1,
                    'type'                 => 'text',
                    'label'                => 'Voornaam',
                    'placeholder'          => 'Voornaam',
                    'isRequired'           => true,
                    'labelPlacement'       => 'hidden_label',
                    'layoutGridColumnSpan' => 6,
                ],
                [
                    'id'                   => 2,
                    'type'                 => 'text',
                    'label'                => 'Achternaam',
                    'placeholder'          => 'Achternaam',
                    'isRequired'           => true,
                    'labelPlacement'       => 'hidden_label',
                    'layoutGridColumnSpan' => 6,
                ],
                [
                    'id'                   => 3,
                    'type'                 => 'email',
                    'label'                => 'E-mail',
                    'placeholder'          => 'E-mail',
                    'isRequired'           => true,
                    'labelPlacement'       => 'hidden_label',
                    'layoutGridColumnSpan' => 6,
                ],
                [
                    'id'                   => 4,
                    'type'                 => 'phone',
                    'label'                => 'Mobiel',
                    'placeholder'          => 'Mobiel',
                    'isRequired'           => false,
                    'labelPlacement'       => 'hidden_label',
                    'layoutGridColumnSpan' => 6,
                ],
                [
                    'id'                   => 5,
                    'type'                 => 'fileupload',
                    'label'                => 'Upload je cv hier',
                    'isRequired'           => false,
                    'labelPlacement'       => 'hidden_label',
                    'layoutGridColumnSpan' => 12,
                    'allowedExtensions'    => 'pdf,doc,docx',
                    'multipleFiles'        => false,
                    'maxFileSize'          => 10,
                ],
                [
                    'id'                   => 6,
                    'type'                 => 'textarea',
                    'label'                => 'Motivatie',
                    'placeholder'          => 'Motivatie (optioneel)',
                    'isRequired'           => false,
                    'labelPlacement'       => 'hidden_label',
                    'layoutGridColumnSpan' => 12,
                ],
            ],
            'button' => ['type' => 'text', 'text' => 'Verstuur sollicitatie'],
        ],
    ];
}

/**
 * Seed every form in pd_gf_form_definitions(). Idempotent — matches by title.
 *
 * @return array[]  Per-form result: ['title' => string, 'action' => 'created|updated|skipped', 'id' => int]
 */
function pd_gf_seed_forms(): array {
    if (!class_exists('GFAPI')) {
        return [['title' => '—', 'action' => 'skipped', 'id' => 0, 'reason' => 'Gravity Forms is not active']];
    }

    $existing  = GFAPI::get_forms();   // all active forms; we index them by title for fast lookup
    $by_title  = [];
    foreach ($existing as $form) {
        $by_title[$form['title']] = $form;
    }

    $results = [];
    foreach (pd_gf_form_definitions() as $form) {
        // Append * to label and placeholder of every required field.
        foreach ($form['fields'] as &$field) {
            if (!empty($field['isRequired'])) {
                if (!empty($field['label']) && substr($field['label'], -1) !== '*') {
                    $field['label'] .= '*';
                }
                if (!empty($field['placeholder']) && substr($field['placeholder'], -1) !== '*') {
                    $field['placeholder'] .= '*';
                }
            }
        }
        unset($field);

        $title = $form['title'];

        if (isset($by_title[$title])) {
            // Preserve the existing ID so references in Site Settings keep working.
            $form['id'] = (int) $by_title[$title]['id'];
            GFAPI::update_form($form);
            $results[] = ['title' => $title, 'action' => 'updated', 'id' => $form['id']];
        } else {
            $new_id = GFAPI::add_form($form);
            $results[] = ['title' => $title, 'action' => 'created', 'id' => (int) $new_id];
        }
    }

    return $results;
}

/**
 * Resolve a form's ID by its title — environments seed different IDs, so
 * templates should look up the ID by the (stable) title instead of hardcoding.
 *
 * Result is cached for the request so repeat calls don't hit the DB.
 */
function pd_gf_id_by_title(string $title): int {
    static $cache = [];
    if (isset($cache[$title])) return $cache[$title];
    if (!class_exists('GFAPI')) return $cache[$title] = 0;

    foreach (GFAPI::get_forms() as $form) {
        if ($form['title'] === $title) {
            return $cache[$title] = (int) $form['id'];
        }
    }
    return $cache[$title] = 0;
}

/**
 * Re-seed on every theme (re)activation. Idempotent — existing forms get
 * updated in place rather than duplicated, so re-activating is safe.
 *
 * Runs late so Gravity Forms has fully initialised its API by the time we
 * call it. GF is loaded as a plugin during 'plugins_loaded' (priority 10);
 * after_switch_theme fires after that on the request that activates the theme.
 */
add_action('after_switch_theme', function () {
    if (!class_exists('GFAPI')) return;
    pd_gf_seed_forms();
});


/* ─────────────────────────────────────────────────────────────────────────
   Tools → Seed Forms — wp-admin page with a button that runs the same
   seeder. Useful on staging/production where shell access (and so wp eval-file)
   isn't available. Idempotent, so safe to re-run.
   ───────────────────────────────────────────────────────────────────────── */

add_action('admin_menu', function () {
    if (!pd_is_local()) return; // dev-only tool — hidden off .local
    add_management_page(
        'Seed Gravity Forms',     // page title (browser tab)
        'Seed Forms',             // menu title (Tools submenu label)
        'manage_options',         // capability — admins only
        'pd-seed-forms',          // slug
        'pd_render_seed_forms_page'
    );
});

function pd_render_seed_forms_page(): void {
    if (!current_user_can('manage_options')) {
        wp_die('Insufficient permissions.');
    }

    // Handle the "Run seed" button submission.
    $results = null;
    if (
        isset($_POST['pd_seed_forms_submit'])
        && check_admin_referer('pd_seed_forms_action', 'pd_seed_forms_nonce')
    ) {
        $results = pd_gf_seed_forms();
    }

    $gf_active   = class_exists('GFAPI');
    $definitions = pd_gf_form_definitions();
    ?>
    <div class="wrap">
        <h1>Seed Gravity Forms</h1>
        <p style="max-width: 720px;">
            Creates or updates the Gravity Forms managed by the theme.
            Forms are matched by <strong>title</strong>: if a form with the same
            title already exists, it gets updated in place (existing ID is
            preserved); otherwise a new form is created. Safe to re-run any time.
        </p>

        <?php if (!$gf_active) : ?>
            <div class="notice notice-error">
                <p>
                    <strong>Gravity Forms is not active.</strong>
                    Activate the plugin under <em>Plugins</em> before seeding.
                </p>
            </div>
        <?php endif; ?>

        <?php if ($results !== null) : ?>
            <div class="notice notice-success">
                <p>
                    <strong><?php echo count($results); ?> form(s) processed.</strong>
                </p>
                <table class="widefat striped" style="margin-top: 8px; max-width: 720px;">
                    <thead>
                        <tr>
                            <th style="width: 110px;">Action</th>
                            <th>Title</th>
                            <th style="width: 80px;">Form ID</th>
                            <th>Note</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $row) :
                            $colors = [
                                'created' => '#46b450',
                                'updated' => '#2271b1',
                                'skipped' => '#d63c3c',
                            ];
                            $color = $colors[$row['action']] ?? '#666';
                        ?>
                            <tr>
                                <td>
                                    <strong style="color: <?php echo esc_attr($color); ?>;">
                                        <?php echo esc_html(strtoupper($row['action'])); ?>
                                    </strong>
                                </td>
                                <td><?php echo esc_html($row['title']); ?></td>
                                <td><?php echo !empty($row['id']) ? (int) $row['id'] : '—'; ?></td>
                                <td><em><?php echo esc_html($row['reason'] ?? ''); ?></em></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <h2 style="margin-top: 32px;">Forms managed by this theme</h2>
        <p style="max-width: 720px; color: #50575e;">
            Definitions live in <code>includes/functions/seed-gravity-forms.php</code> →
            <code>pd_gf_form_definitions()</code>. Edit that function and re-run the
            seed to push changes.
        </p>
        <table class="widefat striped" style="max-width: 720px;">
            <thead>
                <tr>
                    <th>Title</th>
                    <th style="width: 100px;">Fields</th>
                    <th style="width: 80px;">Current ID</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($definitions as $form) :
                    $current_id = $gf_active ? pd_gf_id_by_title($form['title']) : 0;
                ?>
                    <tr>
                        <td><strong><?php echo esc_html($form['title']); ?></strong></td>
                        <td><?php echo count($form['fields'] ?? []); ?></td>
                        <td><?php echo $current_id ? (int) $current_id : '<em style="color:#888;">not seeded</em>'; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <form method="post" style="margin-top: 24px;">
            <?php wp_nonce_field('pd_seed_forms_action', 'pd_seed_forms_nonce'); ?>
            <?php submit_button(
                'Run seed',
                'primary large',
                'pd_seed_forms_submit',
                false,
                $gf_active ? [] : ['disabled' => 'disabled']
            ); ?>
        </form>
    </div>
    <?php
}
