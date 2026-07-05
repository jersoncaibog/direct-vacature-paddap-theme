<?php

/**
 * One-time rewrite-rule flush.
 *
 * Registering or changing a CPT slug / taxonomy doesn't regenerate WordPress'
 * cached rewrite rules — normally you'd have to visit Settings → Permalinks
 * and re-save. This flushes them automatically, but only once per version:
 * bump SP_REWRITE_VERSION whenever CPT/taxonomy rewrite rules change.
 *
 * Runs at init priority 99 so all CPTs/taxonomies (registered at the default
 * priority 10) are already in place before flushing.
 */
add_action('init', function () {
    $version = '2025-07-02-1'; // bump to force a re-flush
    if (get_option('sp_rewrite_version') !== $version) {
        flush_rewrite_rules(false);
        update_option('sp_rewrite_version', $version);
    }
}, 99);
