<?php

/* Facts & Figures — content comes from
   Site Settings → Content Details Page → Facts & Figures. */

$cdp = get_field('content_details_page', 'option') ?: [];
$ff  = $cdp['facts_figures'] ?? [];

$heading   = trim((string) ($ff['heading']           ?? ''));
$highlight = trim((string) ($ff['heading_highlight'] ?? ''));
$cards     = $ff['cards']             ?? [];

// Sensible defaults so the section renders out of the box.
if ($heading === '') {
    $heading   = 'Facts & Figures';
    $highlight = 'Figures';
}

// Heading: colour the highlighted word green (the highlight is a word WITHIN
// the heading, not appended). Mirrors employer-contact-section / hero.
$heading_html = esc_html($heading);
if ($highlight) {
    $heading_html = str_ireplace(
        esc_html($highlight),
        '<span class="font-display text-[52px] leading-11.25 text-green">' . esc_html($highlight) . '</span>',
        $heading_html
    );
}
if (empty($cards)) {
    $cards = [
        ['number' => '000',  'description' => 'Korte facts & figures tekst over enkele regels'],
        ['number' => '430',  'description' => '430 sollicitanten in 3 maanden'],
        ['number' => '+100', 'description' => 'Een hecht team van ruim 100 bevlogen collega\'s'],
        ['number' => '360º', 'description' => 'Toekomstbestendig met de 360º methodiek'],
    ];
}

?>

<section class="container container--lg">
    <div class="container__inner py-36">
        <div class="flex flex-col items-center gap-18">

            <?php if ($heading) : ?>
            <h2 class="font-display font-extrabold text-[52px] leading-11.25 uppercase text-center text-dark m-0">
                <?php echo $heading_html; ?>
            </h2>
            <?php endif; ?>

            <?php if (!empty($cards)) : ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 w-full">
                <?php foreach ($cards as $i => $card) :
                    $number      = $card['number']      ?? '';
                    $description = $card['description'] ?? '';
                    if ($number === '' && $description === '') continue;

                    // Cards 1 & 3 (even index) sage; cards 2 & 4 (odd index) dark.
                    $is_sage  = ($i % 2 === 0);
                    $line_cls = $is_sage ? 'bg-sage'   : 'bg-dark';
                    $num_cls  = $is_sage ? 'text-sage' : 'text-dark';
                ?>
                <div class="group bg-cream rounded-[5px] pt-9 px-9 pb-12 min-h-[302px] flex flex-col justify-between gap-9">
                    <div class="flex flex-col gap-6">
                        <div class="h-0.75 w-full <?php echo $line_cls; ?> transition-[height,background-color] duration-300 ease-(--ease) group-hover:h-3 group-hover:bg-green"></div>
                        <?php if ($number !== '') : ?>
                        <span class="font-display font-extrabold text-[90px] leading-[58px] uppercase <?php echo $num_cls; ?> transition-[color] duration-300 ease-(--ease) group-hover:text-green">
                            <?php echo esc_html($number); ?>
                        </span>
                        <?php endif; ?>
                    </div>
                    <?php if ($description !== '') : ?>
                    <p class="font-body font-normal text-[18px] leading-8 text-dark m-0">
                        <?php echo nl2br(esc_html($description)); ?>
                    </p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

        </div>
    </div>
</section>
