<?php

/*
 * Job seeder — CLI entry point.
 *
 * This is a thin wrapper around pd_seed_jobs() (defined in
 * includes/functions/seed-jobs.php), which is the single source of truth shared
 * with the "Tools → Seed Jobs" admin page. Keeping one implementation prevents
 * the two from drifting apart.
 *
 * Run via LocalWP site shell (or any WP-CLI):
 *   wp eval-file wp-content/themes/direct-vacature-paddap-theme/data/seeds/jobs.php
 */

if (!function_exists('pd_seed_jobs')) {
    echo "pd_seed_jobs() not found — is the theme active?\n";
    return;
}

$results = pd_seed_jobs();

$created = 0;
$failed  = 0;
foreach ($results as $row) {
    if ($row['action'] === 'created') {
        $created++;
        echo "Created: {$row['title']} (ID: {$row['id']})\n";
    } else {
        $failed++;
        echo "FAILED:  {$row['title']} — {$row['reason']}\n";
    }
}

echo "Done. {$created} job(s) created" . ($failed ? ", {$failed} failed" : '') . ".\n";
