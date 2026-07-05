<?php

/*
 * Gravity Forms seed — creates/updates the forms defined in
 * includes/functions/seed-gravity-forms.php. Idempotent: re-runs preserve existing
 * form IDs, so references stored elsewhere (Site Settings, postmeta, etc.)
 * keep working.
 *
 * Via LocalWP:
 *   1. Open the Local app → click "Site Shell" on this site
 *   2. Run: wp eval-file wp-content/themes/direct-vacature-paddap-theme/data/seeds/gravity-forms.php
 *
 * Via WP-CLI (if installed globally):
 *   wp eval-file wp-content/themes/direct-vacature-paddap-theme/data/seeds/gravity-forms.php
 *   (run from the WordPress root directory)
 *
 * Note: the same seeder is wired up to run automatically on theme
 * (re)activation — see the after_switch_theme hook in
 * includes/functions/seed-gravity-forms.php. This file just gives you a manual
 * trigger for re-seeding without flipping the theme.
 */

if (!class_exists('GFAPI')) {
    echo "Gravity Forms is not active — nothing to seed.\n";
    return;
}

if (!function_exists('pd_gf_seed_forms')) {
    echo "pd_gf_seed_forms() is missing — the theme isn't loaded.\n";
    return;
}

$results = pd_gf_seed_forms();

foreach ($results as $row) {
    printf("%-9s  %-30s  ID: %d\n", strtoupper($row['action']), $row['title'], $row['id']);
}

echo "Done. " . count($results) . " form(s) processed.\n";
