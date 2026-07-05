<?php

/**
 * Footer block.
 *
 * Link columns and legal links are managed via WordPress menus
 * (Appearance → Menus). Assign menus to the footer locations
 * registered in functions.php.
 */

$columns = [
    'footer_werkzoekenden' => 'Voor werkzoekenden',
    'footer_werkgevers'    => 'Voor werkgevers',
    'footer_over_ons'      => 'Over ons',
    'footer_sectoren'      => 'Sectoren',
];

// Shared class list applied to every link inside a column menu.
$link_classes = '[&_a]:text-sm [&_a]:font-normal [&_a]:text-dark/60 [&_a]:tracking-[-0.15px] [&_a]:transition-colors [&_a:hover]:text-dark';

?>

<div class="container container--lg bg-white border-t border-black/8">
    <div class="container__inner pt-16.25">
        <div class="flex flex-col gap-12">

            <!-- ── Top row: link columns ─────────────────────────── -->
            <div class="grid grid-cols-2 gap-x-8 gap-y-10 lg:grid-cols-4">
                <?php foreach ($columns as $location => $heading) :
                    if (!has_nav_menu($location)) continue;
                ?>
                    <div class="flex flex-col gap-4">
                        <h4 class="text-base font-semibold text-forest tracking-[-0.31px]"><?php echo esc_html($heading); ?></h4>
                        <?php wp_nav_menu([
                            'theme_location' => $location,
                            'container'      => false,
                            'menu_class'     => 'list-none p-0 m-0 flex flex-col gap-2 ' . $link_classes,
                            'depth'          => 1,
                            'fallback_cb'    => false,
                        ]); ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- ── Bottom row: logo · copyright · legal ───────────── -->
            <div class="flex flex-col gap-6 border-t border-black/8 pt-8 pb-16.25 lg:flex-row lg:items-center lg:justify-between lg:gap-0">

                <!-- Logo -->
                <a href="<?php echo esc_url(home_url('/')); ?>" class="text-base font-semibold text-green-dark tracking-[-0.31px]">
                    <?php echo esc_html(get_bloginfo('name')); ?>
                </a>

                <!-- Copyright -->
                <p class="text-sm text-dark/60 tracking-[-0.15px]">
                    &copy; <?php echo date('Y'); ?> <?php echo esc_html(get_bloginfo('name')); ?>. Alle rechten voorbehouden.
                </p>

                <!-- Legal links -->
                <?php if (has_nav_menu('footer_legal')) : ?>
                    <?php wp_nav_menu([
                        'theme_location' => 'footer_legal',
                        'container'      => 'nav',
                        'container_class' => 'footer-legal',
                        'container_aria_label' => 'Legal',
                        'menu_class'     => 'list-none p-0 m-0 flex flex-row items-center gap-6 ' . $link_classes,
                        'depth'          => 1,
                        'fallback_cb'    => false,
                    ]); ?>
                <?php endif; ?>

            </div>

        </div>
    </div>
</div>
