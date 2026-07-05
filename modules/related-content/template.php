<?php

$heading    = get_field('heading') ?: 'Gerelateerde verhalen';
$source     = get_field('source') ?: '';
$current_id = get_the_ID();

/* Auto-key off the current content post's own category when no source is set.
   This lets the block sit on the single-content template and always show items
   from the same category as the post being viewed. */
if ($source === '' && get_post_type($current_id) === 'content') {
    $terms = get_the_terms($current_id, 'content_categorie');
    if (!empty($terms) && !is_wp_error($terms)) {
        $source = $terms[0]->slug;
    }
}

/* ── Content items for the chosen category ───────────────────────────────
   The "source" field is a single content_categorie slug; all matching content
   items are fetched (current post excluded). The first 3 are visible, the rest
   stay hidden until "Laad meer".
   ──────────────────────────────────────────────────────────────────────── */
$args = [
    'post_type'      => 'content',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'post__not_in'   => [$current_id],
    'orderby'        => 'date',
    'order'          => 'DESC',
];

if ($source !== '') {
    $args['tax_query'] = [[
        'taxonomy' => 'content_categorie',
        'field'    => 'slug',
        'terms'    => $source,
    ]];
}

$items = [];
$q = new WP_Query($args);
while ($q->have_posts()) {
    $q->the_post();
    $items[] = pd_event_card_data(get_the_ID());
}
wp_reset_postdata();

if (empty($items)) return;

$has_more = count($items) > 3;

// Label background per category type (mirrors content-overview).
$label_styles = [
    'team'   => 'bg-dark text-white',
    'case'   => 'bg-green text-dark',
    'blog'   => 'bg-sage text-dark',
    'nieuws' => 'bg-white text-dark',
];

?>

<section class="related-content container container--lg bg-cream" data-related-content-block>
    <div class="container__inner py-36">
        <div class="flex flex-col gap-18">

            <h2 class="font-display font-extrabold text-[52px] leading-11.25! uppercase text-dark text-center m-0">
                <?php echo esc_html($heading); ?>
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php foreach ($items as $i => $item) :
                    $cat_raw   = trim((string) ($item['category'] ?? ''));
                    $cat_slug  = strtolower($cat_raw);
                    $title     = $item['title']         ?? '';
                    $opdr      = $item['opdrachtgever']  ?? '';
                    $image     = $item['image']         ?? '';
                    $url       = $item['url']           ?? '#';
                    $is_case   = ($cat_slug === 'case');
                    $label_cls = $label_styles[$cat_slug] ?? 'bg-sage text-dark';
                ?>
                <article class="content-card group" data-rc-card<?php if ($i >= 3) echo ' hidden'; ?>>
                    <a href="<?php echo esc_url($url); ?>" class="flex flex-col h-full no-underline">

                        <!-- Image + label -->
                        <div class="relative h-51.5 rounded-t-[5px] overflow-hidden shrink-0">
                            <?php if ($image) : ?>
                            <div class="absolute inset-0 bg-cover bg-center" style="background-image:url('<?php echo esc_url($image); ?>');"></div>
                            <?php endif; ?>
                            <!-- Green gradient (hover) -->
                            <div class="content-card__gradient absolute inset-0 pointer-events-none"></div>
                            <?php if ($cat_raw) : ?>
                            <span class="absolute top-6 left-6 px-1.5 py-1.5 text-[14px] leading-[19px] font-medium uppercase tracking-[0.1em] <?php echo $label_cls; ?>">
                                <?php echo esc_html($cat_raw); ?>
                            </span>
                            <?php endif; ?>
                        </div>

                        <!-- Content -->
                        <div class="flex-1 min-h-70 bg-white rounded-b-[5px] p-9 flex flex-col">
                            <div class="flex flex-col justify-between flex-1 gap-6">

                                <?php if ($is_case) : ?>
                                    <div class="flex flex-col gap-9">
                                        <?php if ($opdr) : ?>
                                        <h3 class="font-display font-extrabold text-[40px] leading-[38px]! uppercase text-dark m-0"><?php echo esc_html($opdr); ?></h3>
                                        <?php endif; ?>
                                        <?php if ($title) : ?>
                                        <p class="font-body font-normal text-[18px] leading-[31.5px] text-dark m-0"><?php echo esc_html($title); ?></p>
                                        <?php endif; ?>
                                    </div>
                                <?php else : ?>
                                    <?php if ($title) : ?>
                                    <p class="font-body font-normal text-[26px] leading-9.75 text-dark m-0"><?php echo esc_html($title); ?></p>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <!-- Bottom line — thickens + turns green on hover -->
                                <div class="h-[3px] w-full bg-dark transition-all duration-(--duration-fast) ease-(--ease) group-hover:h-3 group-hover:bg-green"></div>

                            </div>
                        </div>

                    </a>
                </article>
                <?php endforeach; ?>
            </div>

            <?php if ($has_more) : ?>
            <div class="flex justify-center">
                <button class="btn btn--secondary btn--muted" data-rc-toggle>Laad meer</button>
            </div>
            <?php endif; ?>

        </div>
    </div>
</section>
