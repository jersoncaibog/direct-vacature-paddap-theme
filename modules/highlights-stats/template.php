<?php

/* Highlights & Stats — a row of stats (big green number + label) with a
   divider line beneath. Content comes from the block's own "Stats" repeater. */

$stats = get_field('stats');

// Sensible defaults so the section renders out of the box (matches the design).
if (empty($stats)) {
    $stats = [
        ['title' => '15.000+', 'subtitle' => 'Actieve vacatures'],
        ['title' => '98%',     'subtitle' => 'Tevreden werkgevers'],
        ['title' => '24u',     'subtitle' => 'Gemiddelde reactietijd'],
        ['title' => '50.000+', 'subtitle' => 'Werkzoekenden'],
    ];
}

?>

<section class="container container--lg">
    <div class="container__inner py-16">

        <?php if (!empty($stats)) : ?>
        <div class="flex flex-col gap-10">

            <div class="grid grid-cols-2 gap-y-10 lg:flex lg:justify-between lg:items-center">
                <?php foreach ($stats as $stat) :
                    $title    = $stat['title']    ?? '';
                    $subtitle = $stat['subtitle'] ?? '';
                    if ($title === '' && $subtitle === '') continue;
                ?>
                <div class="flex flex-col items-center gap-2 text-center">
                    <?php if ($title !== '') : ?>
                    <span class="font-body font-bold text-green-dark text-[48px] leading-none tracking-[-0.6px]">
                        <?php echo esc_html($title); ?>
                    </span>
                    <?php endif; ?>
                    <?php if ($subtitle !== '') : ?>
                    <span class="font-body font-medium text-dark/60 text-base leading-6">
                        <?php echo esc_html($subtitle); ?>
                    </span>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="border-t border-black/30"></div>

        </div>
        <?php endif; ?>

    </div>
</section>
