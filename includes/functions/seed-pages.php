<?php

/* ─────────────────────────────────────────────────────────────────────────
   Page seeder — callable function + Tools admin page.
   Mirrors the Seed Jobs / Seed Content pattern. Creates the theme's core
   pages (by slug, non-destructively) and rebuilds the primary nav menu.
   ───────────────────────────────────────────────────────────────────────── */

function pd_seed_pages(): array {
    $results = [];

    // Helper: insert a page if the slug doesn't exist yet; logs to $results either way.
    $make_page = function (string $title, string $slug, int $parent = 0) use (&$results): int {
        // Build the full hierarchical path so child-page lookups don't match
        // an unrelated top-level page that happens to share the same slug.
        $path = $slug;
        if ($parent) {
            $parent_post = get_post($parent);
            if ($parent_post) $path = $parent_post->post_name . '/' . $slug;
        }

        $existing = get_page_by_path($path, OBJECT, 'page');
        if ($existing) {
            $results[] = ['action' => 'existing', 'title' => $title, 'id' => (int) $existing->ID, 'reason' => "/$path/"];
            return (int) $existing->ID;
        }

        $id = wp_insert_post([
            'post_type'   => 'page',
            'post_status' => 'publish',
            'post_title'  => $title,
            'post_name'   => $slug,
            'post_parent' => $parent,
        ]);

        if (!$id || is_wp_error($id)) {
            $results[] = ['action' => 'failed', 'title' => $title, 'id' => 0, 'reason' => 'wp_insert_post failed'];
            return 0;
        }

        $results[] = ['action' => 'created', 'title' => $title, 'id' => (int) $id, 'reason' => "/$path/"];
        return (int) $id;
    };

    // ── Top-level pages ──────────────────────────────────────────────────────

    $home_id       = $make_page('Home', 'home');
    $make_page('Vacatures',        'vacatures');
    $werkgevers_id = $make_page('Werkgevers', 'werkgevers');
    $make_page('Content',          'content');
    $make_page('Contact',          'contact');
    $make_page('Open Sollicitatie', 'open-sollicitatie');
    $make_page('Mijn Favorieten',  'favorieten-vacatures');

    // ── Child pages ──────────────────────────────────────────────────────────
    // Voor Werkgevers lives at /werkgevers/aanmelden/, matching the Figma
    // "Werkgevers - aanmelden" employer sign-up page.
    $make_page('Voor Werkgevers', 'aanmelden', $werkgevers_id);

    // ── Set Home as the static front page ────────────────────────────────────

    if ($home_id && get_option('page_on_front') != $home_id) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $home_id);
        $results[] = ['action' => 'front-page', 'title' => 'Home', 'id' => $home_id, 'reason' => 'set as static front page'];
    }

    // ── Primary nav menu ─────────────────────────────────────────────────────
    // Always wipes and rebuilds: Vacatures, Werkgevers, Content, Contact.

    $menu_name     = 'Primary Menu';
    $menu_location = 'primary';

    $existing_menu = wp_get_nav_menu_object($menu_name);
    $menu_id       = $existing_menu ? (int) $existing_menu->term_id : wp_create_nav_menu($menu_name);

    if (is_wp_error($menu_id)) {
        $results[] = ['action' => 'failed', 'title' => $menu_name, 'id' => 0, 'reason' => $menu_id->get_error_message()];
        return $results;
    }

    foreach (wp_get_nav_menu_items($menu_id) as $item) {
        wp_delete_post($item->ID, true);
    }

    $nav_items = [
        ['Vacatures',  'vacatures'],
        ['Werkgevers', 'werkgevers'],
        ['Content',    'content'],
        ['Contact',    'contact'],
    ];

    foreach ($nav_items as [$label, $slug]) {
        $page = get_page_by_path($slug, OBJECT, 'page');
        if (!$page) {
            $results[] = ['action' => 'failed', 'title' => "Nav: $label", 'id' => 0, 'reason' => "page /$slug/ not found"];
            continue;
        }

        $item_id = wp_update_nav_menu_item($menu_id, 0, [
            'menu-item-title'     => $label,
            'menu-item-object'    => 'page',
            'menu-item-object-id' => $page->ID,
            'menu-item-type'      => 'post_type',
            'menu-item-status'    => 'publish',
        ]);

        $results[] = ['action' => 'nav-item', 'title' => "Nav: $label", 'id' => (int) $item_id, 'reason' => "→ $slug"];

        // Werkgevers gets an "Aanmelden" dropdown child, linking to the
        // /werkgevers/aanmelden/ employer sign-up page.
        if ($slug === 'werkgevers' && !is_wp_error($item_id)) {
            $child_page = get_page_by_path('werkgevers/aanmelden', OBJECT, 'page');
            if ($child_page) {
                $child_id = wp_update_nav_menu_item($menu_id, 0, [
                    'menu-item-title'     => 'Aanmelden',
                    'menu-item-object'    => 'page',
                    'menu-item-object-id' => $child_page->ID,
                    'menu-item-type'      => 'post_type',
                    'menu-item-status'    => 'publish',
                    'menu-item-parent-id' => $item_id,
                ]);
                $results[] = ['action' => 'nav-item', 'title' => 'Nav: Aanmelden', 'id' => (int) $child_id, 'reason' => '→ werkgevers/aanmelden (child)'];
            }
        }
    }

    $locations = get_theme_mod('nav_menu_locations', []);
    $locations[$menu_location] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);

    return $results;
}

/* ─────────────────────────────────────────────────────────────────────────
   Tools → Seed Pages — wp-admin page
   ───────────────────────────────────────────────────────────────────────── */

add_action('admin_menu', function () {
    if (!pd_is_local()) return; // dev-only tool — hidden off .local
    add_management_page(
        'Seed Pages',
        'Seed Pages',
        'manage_options',
        'pd-seed-pages',
        'pd_render_seed_pages_page'
    );
});

function pd_render_seed_pages_page(): void {
    if (!current_user_can('manage_options')) {
        wp_die('Insufficient permissions.');
    }

    $results = null;

    if (
        isset($_POST['pd_seed_pages_submit'])
        && check_admin_referer('pd_seed_pages_action', 'pd_seed_pages_nonce')
    ) {
        $results = pd_seed_pages();
    }
    ?>
    <div class="wrap">
        <h1>Seed Pages</h1>
        <p style="max-width: 720px;">
            Creates the theme's core pages (Home, Vacatures, Werkgevers, Content, Contact,
            Open Sollicitatie, Mijn Favorieten at <code>/favorieten-vacatures/</code>, and
            Voor Werkgevers as a child page at <code>/werkgevers/aanmelden/</code>) if they
            don't already exist by slug, sets Home as the static front page, and rebuilds
            the <strong>Primary Menu</strong> (Vacatures / Werkgevers / Content / Contact —
            Werkgevers also gets an "Aanmelden" dropdown child).
        </p>

        <div class="notice notice-warning" style="max-width: 720px;">
            <p>
                Existing pages are matched by slug and left untouched — this only
                <strong>creates missing pages</strong>. It always <strong>deletes and
                rebuilds</strong> the Primary Menu items though. Old pages you no longer
                need (e.g. leftover Domeinen/Diensten/Evenementen pages) are <strong>not</strong>
                deleted automatically — remove those manually under Pages first.
            </p>
        </div>

        <?php if ($results !== null) : ?>
            <div class="notice notice-success" style="max-width: 720px;">
                <p><strong>Done.</strong></p>
                <table class="widefat striped" style="margin-top: 8px;">
                    <thead>
                        <tr>
                            <th style="width: 90px;">Status</th>
                            <th>Title</th>
                            <th style="width: 70px;">Post/Item ID</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $row) :
                            $colors = [
                                'created'    => '#46b450',
                                'front-page' => '#46b450',
                                'nav-item'   => '#46b450',
                                'existing'   => '#996800',
                                'failed'     => '#d63c3c',
                            ];
                            $color = $colors[$row['action']] ?? '#d63c3c';
                        ?>
                            <tr>
                                <td><strong style="color: <?php echo esc_attr($color); ?>;"><?php echo esc_html(strtoupper($row['action'])); ?></strong></td>
                                <td><?php echo esc_html($row['title']); ?></td>
                                <td><?php echo $row['id'] ? (int) $row['id'] : '—'; ?></td>
                                <td><em><?php echo esc_html($row['reason'] ?? ''); ?></em></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <form method="post" style="margin-top: 24px;">
            <?php wp_nonce_field('pd_seed_pages_action', 'pd_seed_pages_nonce'); ?>
            <?php submit_button('Seed pages', 'primary large', 'pd_seed_pages_submit'); ?>
        </form>
    </div>
    <?php
}
