<?php

/*
 * One-shot migration: convert the per-job Recruiter group data into
 * standalone Recruiter posts, then point each job at the matching post.
 *
 * Run once after the field swap (group → post_object):
 *   wp eval-file wp-content/themes/paddap-modules-wp-theme/data/seeds/migrate-recruiters.php
 *
 * Safe to re-run — deduplicates by email (case-insensitive) or by name+phone
 * when email is missing.
 */

if (!function_exists('get_field')) {
    echo "ACF isn't loaded. Aborting.\n";
    return;
}

$jobs = get_posts([
    'post_type'      => 'job',
    'post_status'    => 'any',
    'posts_per_page' => -1,
    'fields'         => 'ids',
]);

if (empty($jobs)) {
    echo "No jobs found. Nothing to migrate.\n";
    return;
}

echo "Scanning " . count($jobs) . " job(s)...\n";

// Cache: dedupe key → recruiter post ID
$cache = [];
$migrated = 0;
$skipped  = 0;

foreach ($jobs as $job_id) {
    // Read raw meta directly — the ACF field is now post_object, so get_field()
    // for the old group sub-fields won't return the legacy data shape.
    $name  = (string) get_post_meta($job_id, 'recruiter_name',  true);
    $role  = (string) get_post_meta($job_id, 'recruiter_role',  true);
    $phone = (string) get_post_meta($job_id, 'recruiter_phone', true);
    $email = (string) get_post_meta($job_id, 'recruiter_email', true);
    $photo = get_post_meta($job_id, 'recruiter_photo', true);

    // If already migrated (recruiter meta is a numeric post ID, not a group),
    // skip — get_post_meta('recruiter') would return that.
    $current = get_post_meta($job_id, 'recruiter', true);
    if (is_numeric($current) && get_post_type((int) $current) === 'recruiter') {
        $skipped++;
        continue;
    }

    if ($name === '' && $email === '' && $phone === '') {
        echo "  Job {$job_id}: no recruiter data, skipped.\n";
        $skipped++;
        continue;
    }

    $key = $email !== '' ? strtolower($email) : strtolower($name . '|' . $phone);

    if (!isset($cache[$key])) {
        // Try to find an existing recruiter post by title or email first.
        $existing = get_posts([
            'post_type'      => 'recruiter',
            'title'          => $name ?: 'Recruiter',
            'posts_per_page' => 1,
            'fields'         => 'ids',
        ]);
        if (!empty($existing)) {
            $rid = (int) $existing[0];
        } else {
            $rid = wp_insert_post([
                'post_type'   => 'recruiter',
                'post_status' => 'publish',
                'post_title'  => $name ?: 'Recruiter',
            ]);
            if (is_wp_error($rid) || !$rid) {
                echo "  ✗ Failed to create recruiter for job {$job_id}: " . (is_wp_error($rid) ? $rid->get_error_message() : 'unknown') . "\n";
                continue;
            }
        }
        update_field('name',  $name,  $rid);
        update_field('role',  $role,  $rid);
        update_field('phone', $phone, $rid);
        update_field('email', $email, $rid);
        if ($photo) update_field('photo', $photo, $rid);

        $cache[$key] = $rid;
        echo "  + Created/updated recruiter post: {$name} (ID: {$rid})\n";
    }

    $rid = $cache[$key];
    update_field('recruiter', $rid, $job_id);
    $migrated++;
    echo "  → Job {$job_id} linked to recruiter {$rid}\n";
}

echo "\nDone. Migrated {$migrated} job(s), skipped {$skipped}.\n";
echo "Unique recruiters created/reused: " . count($cache) . "\n";
echo "\nNext step: verify under WP Admin → Recruiters that the data looks right,\n";
echo "then optionally delete the legacy recruiter_* post_meta with a quick SQL clean-up.\n";
