<?php

/* ─────────────────────────────────────────────────────────────────────────
   Footer menu seeder — callable function + Tools admin page.
   Mirrors the Seed Pages pattern. Builds the five footer menus and assigns
   them to their theme locations, so they don't have to be created by hand
   under Appearance → Menus.

   Items link to a seeded page where one exists (by slug); everything else is
   added as a custom link (some target pages don't exist yet — the link is
   created anyway so it's ready once the page is built).
   ───────────────────────────────────────────────────────────────────────── */

function pd_seed_footer_menus(): array {
    $results = [];

    // Add a single item to a menu. Each $item is one of:
    //   ['label' => '…', 'page' => 'slug' | 'parent/slug']  → links to a page
    //   ['label' => '…', 'url'  => '/path/' | 'https://…']  → custom link
    // A 'page' that can't be resolved falls back to a custom link on its path.
    $add_item = function (int $menu_id, array $item) use (&$results): void {
        $label = $item['label'];

        if (!empty($item['page'])) {
            $page = get_page_by_path($item['page'], OBJECT, 'page');
            if ($page) {
                $id = wp_update_nav_menu_item($menu_id, 0, [
                    'menu-item-title'     => $label,
                    'menu-item-object'    => 'page',
                    'menu-item-object-id' => $page->ID,
                    'menu-item-type'      => 'post_type',
                    'menu-item-status'    => 'publish',
                ]);
                $results[] = ['action' => 'nav-item', 'title' => $label, 'id' => (int) $id, 'reason' => '→ page /' . $item['page'] . '/'];
                return;
            }
            $item['url'] = '/' . $item['page'] . '/';
        }

        $url = $item['url'] ?? '#';
        if ($url !== '#' && !preg_match('#^https?://#', $url)) {
            $url = home_url($url);
        }

        $id = wp_update_nav_menu_item($menu_id, 0, [
            'menu-item-title'  => $label,
            'menu-item-url'    => $url,
            'menu-item-type'   => 'custom',
            'menu-item-status' => 'publish',
        ]);
        $results[] = ['action' => 'nav-item', 'title' => $label, 'id' => (int) $id, 'reason' => '→ ' . $url];
    };

    // Get-or-create a menu by name, wipe its items, refill it, and bind it to
    // its theme location. Always rebuilds — safe to re-run.
    $build_menu = function (string $menu_name, string $location, array $items) use (&$results, $add_item): void {
        $existing = wp_get_nav_menu_object($menu_name);
        $menu_id  = $existing ? (int) $existing->term_id : wp_create_nav_menu($menu_name);

        if (is_wp_error($menu_id)) {
            $results[] = ['action' => 'failed', 'title' => $menu_name, 'id' => 0, 'reason' => $menu_id->get_error_message()];
            return;
        }

        foreach (wp_get_nav_menu_items($menu_id) as $it) {
            wp_delete_post($it->ID, true);
        }

        foreach ($items as $item) {
            $add_item($menu_id, $item);
        }

        $locations            = get_theme_mod('nav_menu_locations', []);
        $locations[$location] = $menu_id;
        set_theme_mod('nav_menu_locations', $locations);

        $results[] = ['action' => 'menu', 'title' => $menu_name, 'id' => (int) $menu_id, 'reason' => '→ location: ' . $location];
    };

    // ── Menu definitions (match the footer design) ───────────────────────────

    $build_menu('Footer: Voor werkzoekenden', 'footer_werkzoekenden', [
        ['label' => 'Vacatures zoeken', 'page' => 'vacatures'],
        ['label' => 'Over ons',         'url'  => '/over-ons/'],
        ['label' => 'Content',          'page' => 'content'],
    ]);

    $build_menu('Footer: Voor werkgevers', 'footer_werkgevers', [
        ['label' => 'Plan demo',      'page' => 'werkgevers/aanmelden'],
        ['label' => 'Contact',        'page' => 'contact'],
        ['label' => 'Succesverhalen', 'url'  => '/succesverhalen/'],
    ]);

    $build_menu('Footer: Over ons', 'footer_over_ons', [
        ['label' => 'Over DirectVacature',   'url'  => '/over-ons/'],
        ['label' => 'Contact',               'page' => 'contact'],
        ['label' => 'Veelgestelde vragen',   'url'  => '/veelgestelde-vragen/'],
    ]);

    $build_menu('Footer: Sectoren', 'footer_sectoren', [
        ['label' => 'ICT',           'url' => '/vacatures/?sector=ict'],
        ['label' => 'Zorg',          'url' => '/vacatures/?sector=zorg'],
        ['label' => 'Bouw',          'url' => '/vacatures/?sector=bouw'],
        ['label' => 'Horeca',        'url' => '/vacatures/?sector=horeca'],
        ['label' => 'Marketing',     'url' => '/vacatures/?sector=marketing'],
        ['label' => 'Meer sectoren', 'page' => 'vacatures'],
    ]);

    $build_menu('Footer: Legal', 'footer_legal', [
        ['label' => 'Privacybeleid',        'url' => '/privacybeleid/'],
        ['label' => 'Algemene voorwaarden', 'url' => '/algemene-voorwaarden/'],
    ]);

    return $results;
}

/* ─────────────────────────────────────────────────────────────────────────
   Tools → Seed Footer Menus — wp-admin page
   ───────────────────────────────────────────────────────────────────────── */

add_action('admin_menu', function () {
    if (!pd_is_local()) return; // dev-only tool — hidden off .local
    add_management_page(
        'Seed Footer Menus',
        'Seed Footer Menus',
        'manage_options',
        'pd-seed-footer-menus',
        'pd_render_seed_footer_menus_page'
    );
});

function pd_render_seed_footer_menus_page(): void {
    if (!current_user_can('manage_options')) {
        wp_die('Insufficient permissions.');
    }

    $results = null;

    if (
        isset($_POST['pd_seed_footer_menus_submit'])
        && check_admin_referer('pd_seed_footer_menus_action', 'pd_seed_footer_menus_nonce')
    ) {
        $results = pd_seed_footer_menus();
    }
    ?>
    <div class="wrap">
        <h1>Seed Footer Menus</h1>
        <p style="max-width: 720px;">
            Builds the five footer menus — <strong>Voor werkzoekenden</strong>,
            <strong>Voor werkgevers</strong>, <strong>Over ons</strong>,
            <strong>Sectoren</strong>, and <strong>Legal</strong> — and assigns each to
            its footer location, so they don't have to be created by hand under
            Appearance&nbsp;→&nbsp;Menus.
        </p>

        <div class="notice notice-warning" style="max-width: 720px;">
            <p>
                Items link to a seeded page where one exists (Vacatures, Content,
                Contact, Aanmelden); everything else is added as a
                <strong>custom link</strong>. Some target pages don't exist yet
                (Over ons, Succesverhalen, Veelgestelde vragen, Privacybeleid, Algemene
                voorwaarden) — the link is still created so it's ready once the page is
                built. Sector links point at <code>/vacatures/?sector=…</code>; adjust the
                query parameter if your filter uses a different key. This always
                <strong>deletes and rebuilds</strong> each footer menu's items.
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
                            <th style="width: 70px;">Menu/Item ID</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $row) :
                            $colors = [
                                'menu'     => '#2271b1',
                                'nav-item' => '#46b450',
                                'failed'   => '#d63c3c',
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
            <?php wp_nonce_field('pd_seed_footer_menus_action', 'pd_seed_footer_menus_nonce'); ?>
            <?php submit_button('Seed footer menus', 'primary large', 'pd_seed_footer_menus_submit'); ?>
        </form>
    </div>
    <?php
}
