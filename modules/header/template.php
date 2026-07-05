<?php

$vacatures_active = is_page('vacatures') || is_singular('job') || is_post_type_archive('job');

/*
 * Per-page header background overrides (optional).
 * slug => any valid CSS colour ('#hex', 'var(--color-...)', etc.)
 */
$header_bg_overrides = [];

$current_slug = is_singular() ? get_post_field('post_name', get_the_ID()) : '';
$header_bg    = $header_bg_overrides[$current_slug] ?? '';

$header_style  = '--header-theme: var(--color-green);';
if ($header_bg) $header_style .= 'background-color: ' . esc_attr($header_bg) . ';';

?>
<div class="container container--lg header--absolute" style="<?php echo esc_attr($header_style); ?>">
    <div class="container__inner flex items-center justify-between h-20">

        <a href="<?php echo home_url(); ?>" class="site-identity"><?php echo esc_html(get_bloginfo('name')); ?></a>

        <!-- Hamburger (mobile only) -->
        <button class="header-hamburger" data-menu-toggle aria-label="Open menu" aria-expanded="false">
            <svg width="24" height="20" viewBox="0 0 24 20" fill="none" aria-hidden="true">
                <path d="M0 1h24M0 10h24M0 19h24" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </button>

        <nav class="header-nav" id="main-nav">
            <?php wp_nav_menu([
                'theme_location'  => 'primary',
                'container'       => 'div',
                'container_id'    => 'main-header-menu',
                'container_class' => 'main-header-nav h-fit',
                'menu_id'         => false,
                'menu_class'      => 'main-header-navbar flex flex-row gap-12',
                'depth'           => 2,
                'fallback_cb'     => false,
            ]); ?>

            <div class="header-nav__actions flex items-center gap-6">
                <a href="/vacatures"
                   class="header-cta inline-flex items-center justify-center h-12 px-10 rounded-full bg-green-dark text-mint font-body font-medium text-base transition-[filter] duration-(--duration-fast) ease-(--ease) hover:brightness-90<?php echo $vacatures_active ? ' is-active' : ''; ?>">Vacatures</a>
                <a href="/favorieten-vacatures" class="h-fit header-heart">
                    <svg width="33" height="29" viewBox="0 0 33 29" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.8486 2.16993C19.9007 0.596776 22.5468 -0.071394 25.1504 0.398445H25.1514C29.5512 1.20144 32.7499 5.03617 32.75 9.50684V9.72559C32.75 12.0364 31.9087 14.2578 30.4004 15.9844L30.3984 15.9863C30.1833 16.2268 29.9582 16.4635 29.7129 16.6895L29.7139 16.6904L18.2139 27.3965L18.2129 27.3955C18.152 27.4554 18.0873 27.5073 18.0352 27.5479C17.5962 27.8893 17.0539 28.0693 16.5 28.0693C15.861 28.0693 15.251 27.8268 14.7812 27.3984L14.7793 27.3965L3.28027 16.6973L2.92676 16.3506C2.81285 16.2327 2.70253 16.1127 2.59473 15.9922L2.59277 15.9893C1.09132 14.2568 0.25 12.0364 0.25 9.72559V9.50684C0.250081 5.03617 3.4488 1.20144 7.84863 0.398445H7.84961C10.4764 -0.0767043 13.1548 0.603954 15.2168 2.22266L15.2178 2.22364C15.6454 2.56195 16.0497 2.93406 16.417 3.35255L16.4932 3.43751L16.5703 3.35255C16.8388 3.05216 17.122 2.76931 17.4258 2.51075L17.4277 2.5088C17.4839 2.46196 17.5405 2.41501 17.5967 2.36817C17.6528 2.32142 17.7086 2.27429 17.7646 2.22755L17.835 2.16993H17.8486ZM24.7051 2.85938C22.385 2.43761 20.0164 3.25672 18.4492 5.01661V5.01759L18.1865 5.31153L18.1855 5.31055L17.4365 6.15235L17.4375 6.15333C17.2025 6.41962 16.8592 6.57618 16.5 6.57618C16.1837 6.57618 15.888 6.45533 15.6592 6.25001L15.5635 6.1543L14.8135 5.31055L14.5508 5.01759V5.01661C12.9836 3.25672 10.615 2.43761 8.29492 2.85938C5.08267 3.44398 2.75008 6.24013 2.75 9.50684V9.72559C2.75 11.6749 3.55907 13.5337 4.98926 14.8613L16.4775 25.5625L16.4951 25.5732C16.5014 25.5759 16.5031 25.5762 16.5 25.5762C16.5042 25.5762 16.5077 25.575 16.5098 25.5742L16.5166 25.5674H16.5176L28.0166 14.8613C29.4409 13.5336 30.25 11.675 30.25 9.72559V9.50684C30.2499 6.24013 27.9173 3.44398 24.7051 2.85938Z" fill="currentColor" stroke="currentColor" stroke-width="0.5"/>
                    </svg>
                </a>
            </div>
        </nav>

    </div>
</div>
