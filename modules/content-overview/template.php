<?php

$heading         = get_field('heading')             ?: 'Content hub';
$cat_placeholder = get_field('category_placeholder') ?: 'Kies een categorie';
$search_placeholder = get_field('search_placeholder') ?: 'Zoek op trefwoord';

/* ── Fetch all content posts (client-side filter + load-more) ───────── */
$query = new WP_Query([
    'post_type'      => 'content',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'DESC',
]);

$items = [];
$categories = []; // slug => display label
if ($query->have_posts()) {
    while ($query->have_posts()) {
        $query->the_post();
        $data = pd_event_card_data(get_the_ID());
        $cat  = trim((string) ($data['category'] ?? ''));
        if ($cat !== '') {
            $categories[strtolower($cat)] = $cat;
        }
        $items[] = $data;
    }
    wp_reset_postdata();
}
ksort($categories);

// Label background per category type.
$label_styles = [
    'team'   => 'bg-dark text-white',
    'case'   => 'bg-green text-dark',
    'blog'   => 'bg-sage text-dark',
    'nieuws' => 'bg-white text-dark',
];

$INITIAL = 9; // 3 rows of 3

/* ── Icons ──────────────────────────────────────────────────────────── */
$icon_chevron = '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M2 5L8 11L14 5" stroke="var(--color-dark)" stroke-width="1.5"/></svg>';
$icon_reset   = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" stroke="var(--color-dark)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2.75 12a9.25 9.25 0 1 0 2.7-6.55"/><path d="M2.75 2.75V8h5.25"/></svg>';
$icon_search  = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" stroke="var(--color-dark)" stroke-width="1.5" stroke-linecap="round"><circle cx="10.5" cy="10.5" r="8"/><path d="M22 22L16.5 16.5"/></svg>';

?>

<section class="content-overview" data-content-overview>

    <!-- ── Hero (heading + filters) ───────────────────────────────────── -->
    <div class="bg-mist">
        <div class="container container--lg">
            <div class="container__inner pt-50.5 pb-12 flex flex-col items-center gap-12">

                <!-- Heading + underline -->
                <div class="flex flex-col gap-3 w-fit">
                    <h1 class="font-display font-extrabold text-[74px] leading-14.5! uppercase text-dark m-0 text-center"><?php echo esc_html($heading); ?></h1>
                    <div class="h-1.5 w-full bg-dark"></div>
                </div>

                <!-- Filters -->
                <div class="flex flex-col md:flex-row justify-between gap-3 w-full">

                    <!-- Left: category dropdown + reset -->
                    <div class="flex gap-3 w-full md:w-102.75">
                        <div class="relative flex-1 min-w-0">
                            <select data-co-filter
                                    class="co-field w-full h-15 pl-6 pr-12 rounded-[5px] bg-cream/80 border-0 text-base text-dark cursor-pointer appearance-none focus:bg-cream focus:outline-none transition-[background-color] duration-(--duration-fast) ease-(--ease)">
                                <option value=""><?php echo esc_html($cat_placeholder); ?></option>
                                <?php foreach ($categories as $slug => $label) : ?>
                                <option value="<?php echo esc_attr($slug); ?>"><?php echo esc_html($label); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none"><?php echo $icon_chevron; ?></span>
                        </div>
                        <button type="button" data-co-reset aria-label="Filters wissen"
                                class="w-15 h-15 shrink-0 flex items-center justify-center rounded-[5px] bg-cream/80 cursor-pointer hover:bg-cream transition-[background-color] duration-(--duration-fast) ease-(--ease)">
                            <?php echo $icon_reset; ?>
                        </button>
                    </div>

                    <!-- Right: search -->
                    <div class="relative w-full md:w-102.75">
                        <input type="text" data-co-search autocomplete="off"
                               placeholder="<?php echo esc_attr($search_placeholder); ?>"
                               class="co-field w-full h-15 pl-6 pr-14 rounded-[5px] bg-cream/80 border-0 text-base text-dark placeholder-dark focus:placeholder-transparent focus:bg-cream focus:outline-none transition-[background-color] duration-(--duration-fast) ease-(--ease)">
                        <span class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none"><?php echo $icon_search; ?></span>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- ── Grid ───────────────────────────────────────────────────────── -->
    <div class="bg-cream">
        <div class="container container--lg">
            <div class="container__inner pt-12 pb-40 flex flex-col items-center gap-12">

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 w-full" data-co-grid>
                    <?php foreach ($items as $i => $item) :
                        $cat_raw   = trim((string) ($item['category'] ?? ''));
                        $cat_slug  = strtolower($cat_raw);
                        $title     = $item['title']         ?? '';
                        $opdr      = $item['opdrachtgever']  ?? '';
                        $image     = $item['image']         ?? '';
                        $url       = $item['url']           ?? '#';
                        $is_case   = ($cat_slug === 'case');
                        $label_cls = $label_styles[$cat_slug] ?? 'bg-sage text-dark';
                        $search    = strtolower(trim($title . ' ' . $opdr . ' ' . $cat_raw));
                    ?>
                    <article class="content-card group"
                             data-co-card
                             data-category="<?php echo esc_attr($cat_slug); ?>"
                             data-search="<?php echo esc_attr($search); ?>"
                             <?php if ($i >= $INITIAL) echo 'hidden'; ?>>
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
                                        <div class="flex flex-col gap-6">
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

                <!-- No results -->
                <p data-co-empty hidden class="text-base text-dark/60">Geen resultaten gevonden.</p>

                <!-- Load more / show less -->
                <div class="flex flex-wrap items-center justify-center gap-3">
                    <div data-co-more-wrap<?php if (count($items) <= $INITIAL) echo ' hidden'; ?>>
                        <button type="button" data-co-more class="btn btn--secondary btn--muted">Laad meer</button>
                    </div>
                    <div data-co-less-wrap hidden>
                        <button type="button" data-co-less class="btn btn--secondary btn--muted">Toon minder</button>
                    </div>
                </div>

            </div>
        </div>
    </div>

</section>
