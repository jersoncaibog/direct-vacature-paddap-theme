<?php

$opt          = get_field('job_alert', 'option') ?: [];
$heading      = trim(($opt['heading']       ?? '') ?: "Ontvang\njobalerts die\nbij je passen");
$subheading   = ($opt['subheading']   ?? '') ?: 'Alleen relevante vacatures, afgestemd op jouw profiel en voorkeuren.';
$bg_image     = ($opt['background_image'] ?? '') ?: home_url('/wp-content/uploads/2026/06/Jobalert-background-scaled.png');
$submit_label = ($opt['submit_label'] ?? '') ?: 'Aanmelden voor jobalerts';

/* ── Job Alerts plugin (PADDAP) form state — no-JS fallback ──────────────
   The plugin handles the POST on init: on success it redirects back with
   ?job-alert-created=true; on validation errors it stores an HTML <ul> in a
   transient (keyed exactly like the plugin's own renderer) and redirects.
   script.js intercepts the submit so normally neither is user-visible.
   ──────────────────────────────────────────────────────────────────────── */
$ja_success = isset($_GET['job-alert-created']) && $_GET['job-alert-created'] === 'true';

$transient_key   = 'job_alert_form_result_' . session_id();
$form_validation = get_transient($transient_key);
if ($form_validation !== false) {
    delete_transient($transient_key);
}
$ja_error = '';
if (!empty($form_validation['content'])) {
    // Plugin stores '<ul><li>msg</li>…</ul>' — flatten to one plain-text line.
    $ja_error = trim(preg_replace('/\s+/', ' ', wp_strip_all_tags(str_replace('</li>', ' ', $form_validation['content']))));
}

$section_style = 'background-color:var(--color-forest);';
if ($bg_image) {
    $section_style = 'background: linear-gradient(rgba(0,0,0,0.2), rgba(0,0,0,0.2)), url(' . esc_url($bg_image) . '); background-size:cover; background-position:center;';
}

$arrow = '<svg width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0 5.6416H14.375" stroke="var(--color-dark)" stroke-width="1.5"/><path d="M9.26392 10.7525L14.375 5.64138L9.26392 0.530273" stroke="var(--color-dark)" stroke-width="1.5"/></svg>';

?>

<section class="ja2-section" style="<?php echo $section_style; ?>">
    <div class="ja2-container">
        <div class="ja2-content">

            <!-- Heading + underline -->
            <div class="ja2-header">
                <h2 class="font-display uppercase text-white m-0 whitespace-pre-line ja2-heading"><?php echo esc_html($heading); ?></h2>
                <div class="bg-white ja2-underline"></div>
            </div>

            <!-- Subheading -->
            <p class="ja2-sub m-0"><?php echo esc_html($subheading); ?></p>

            <!-- Form — handled by the Job Alerts plugin POST handler on init.
                 script.js submits it via fetch so the page never reloads. -->
            <form class="ja2-form" data-ja2-form method="POST" action=""<?php if ($ja_success) echo ' hidden'; ?>>

                <?php wp_nonce_field('job_alert_nonce'); ?>
                <input type="hidden" name="job-alert-submit" value="1">
                <input type="hidden" name="job-alert-privacy" value="1">

                <p class="ja2-error m-0" data-ja2-error<?php if (!$ja_error) echo ' hidden'; ?>><?php echo esc_html($ja_error); ?></p>

                <!-- Honeypot — hidden from humans, bots fill it -->
                <div class="ja2-hp" aria-hidden="true">
                    <input type="text" name="job-alert-gender" tabindex="-1" autocomplete="off">
                </div>

                <!-- Row 1: name -->
                <div class="ja2-form__row">
                    <input type="text" name="job-alert-name" placeholder="Naam*" class="field" required>
                </div>

                <!-- Row 2: email -->
                <div class="ja2-form__row">
                    <input type="email" name="job-alert-email" placeholder="E-mailadres*" class="field" required>
                </div>

                <!-- Row 3: submit -->
                <button type="submit" class="field-submit" data-ja2-submit>
                    <span data-ja2-label><?php echo esc_html($submit_label); ?></span>
                    <?php echo $arrow; ?>
                </button>

            </form>

            <!-- Success message (hidden until JS shows it) -->
            <div class="ja2-success" data-ja2-success<?php if (!$ja_success) echo ' hidden'; ?>>
                <p class="m-0">Bedankt! Je ontvangt binnenkort jobalerts in je inbox.</p>
            </div>

        </div>
    </div>
</section>
