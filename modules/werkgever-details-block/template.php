<?php

$post_id      = get_the_ID();
$title        = get_field('title', $post_id)   ?: get_the_title();
$tagline      = get_field('tagline', $post_id) ?: '';
$about        = get_field('about', $post_id)   ?: '';
$location     = get_field('location', $post_id)     ?: '';
$company_size = get_field('company_size', $post_id) ?: '';
$website      = get_field('website', $post_id)      ?: '';

$image    = get_field('image', $post_id);
$image_id = is_array($image) ? ($image['ID'] ?? 0) : 0;
if (!$image_id) $image_id = get_post_thumbnail_id($post_id);
$image_url = $image_id ? wp_get_attachment_image_url($image_id, 'large') : ($image['url'] ?? '');
$image_alt = is_array($image) ? ($image['alt'] ?? $title) : $title;

?>

<section class="werkgever-details">

    <!-- ── Hero ──────────────────────────────────────────────────────── -->
    <div class="werkgever-details__hero relative bg-cream">
        <div class="container container--lg">
            <div class="container__inner pt-24 pb-10 lg:pt-40 lg:pb-16">
                <h1 class="font-display font-extrabold text-[40px] leading-9! lg:text-[74px] lg:leading-14.5! uppercase text-dark m-0 max-w-265.75"><?php echo esc_html($title); ?></h1>
                <?php if ($tagline) : ?>
                <p class="text-lg lg:text-xl text-dark/70 mt-6 max-w-212"><?php echo esc_html($tagline); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ── Image + About ─────────────────────────────────────────────── -->
    <div class="bg-white">
        <div class="container container--lg">
            <div class="container__inner py-15 lg:py-25">
                <div class="flex flex-col lg:flex-row gap-10 lg:gap-20 items-start">

                    <?php if ($image_url) : ?>
                    <div class="w-full lg:w-1/2 shrink-0">
                        <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>" class="w-full h-auto rounded-[5px]">
                    </div>
                    <?php endif; ?>

                    <div class="w-full flex flex-col gap-9">
                        <?php if ($about) : ?>
                        <div class="text-[18px] leading-8 text-dark flex flex-col gap-6"><?php echo wp_kses_post($about); ?></div>
                        <?php endif; ?>

                        <?php if ($location || $company_size || $website) : ?>
                        <div class="flex flex-col gap-4 border-t border-muted pt-9">
                            <?php if ($location) : ?>
                            <p class="m-0 text-base text-dark"><strong>Locatie:</strong> <?php echo esc_html($location); ?></p>
                            <?php endif; ?>
                            <?php if ($company_size) : ?>
                            <p class="m-0 text-base text-dark"><strong>Bedrijfsgrootte:</strong> <?php echo esc_html($company_size); ?></p>
                            <?php endif; ?>
                            <?php if ($website) : ?>
                            <p class="m-0 text-base text-dark"><strong>Website:</strong> <a href="<?php echo esc_url($website); ?>" target="_blank" rel="noopener"><?php echo esc_html($website); ?></a></p>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>

</section>
