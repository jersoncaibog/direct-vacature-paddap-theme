<?php

$heading      = get_field('heading')      ?: 'Vandaag solliciteren, morgen direct aan de slag';
$highlight    = get_field('heading_highlight') ?: 'direct';
$subheading   = get_field('subheading')   ?: 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.';
$functie_ph   = get_field('functie_placeholder')  ?: 'Functie of trefwoord';
$locatie_ph   = get_field('locatie_placeholder')  ?: 'Locatie';
$button_label = get_field('button_label') ?: 'Zoek banen';
$filters_label = get_field('filters_label') ?: 'Populair:';

$filters = get_field('quick_filters');
if (empty($filters)) {
    $filters = array_map(fn($l) => ['label' => $l], ['ICT', 'Bouw', 'Zorg', 'Horeca', 'Marketing', 'Sales']);
}

// Optional padding overrides. When set, the inline style beats the default
// pt-*/pb-* utilities at every breakpoint; when empty, the responsive defaults
// (pt-40 pb-20 lg:pt-50 lg:pb-30) stand.
$padding_top    = get_field('padding_top');
$padding_bottom = get_field('padding_bottom');
$pad_style = '';
if ($padding_top !== '' && $padding_top !== null)       $pad_style .= 'padding-top:' . (int) $padding_top . 'px;';
if ($padding_bottom !== '' && $padding_bottom !== null) $pad_style .= 'padding-bottom:' . (int) $padding_bottom . 'px;';

// Wrap the highlighted word(s) in the Playfair accent span (green italic).
$heading_html = esc_html($heading);
if ($highlight !== '' && ($pos = mb_stripos($heading, $highlight)) !== false) {
    $len   = mb_strlen($highlight);
    $before = esc_html(mb_substr($heading, 0, $pos));
    $word   = esc_html(mb_substr($heading, $pos, $len));
    $after  = esc_html(mb_substr($heading, $pos + $len));
    $heading_html = $before
        . '<span class="hero-search__accent font-accent italic text-green">' . $word . '</span>'
        . $after;
}

?>

<section class="hero-search bg-cream">
    <div class="mx-auto w-full px-5 pt-40 pb-20 lg:pt-50 lg:pb-30 flex flex-col items-center gap-9 text-center"<?php echo $pad_style ? ' style="' . esc_attr($pad_style) . '"' : ''; ?>>

        <?php if ($heading) : ?>
        <h1 class="max-w-[675px] font-body font-bold text-forest text-[36px] leading-[42px]! lg:text-[56px] lg:leading-[62px]! tracking-[-0.82px]">
            <?= $heading_html ?>
        </h1>
        <?php endif; ?>

        <?php if ($subheading) : ?>
        <p class="max-w-[672px] font-medium text-black/50 text-base leading-6">
            <?= esc_html($subheading) ?>
        </p>
        <?php endif; ?>

        <!-- Search bar (visual only) -->
        <div class="w-full max-w-192.5 flex flex-col md:flex-row items-stretch gap-3 p-3 bg-white border border-black/8 rounded-2xl shadow-[0_4px_14px_-4px_rgba(0,0,0,0.04)]">

            <!-- Functie / keyword -->
            <div class="flex-1 flex items-center gap-3 h-12 px-4 bg-cream rounded-[20px]">
                <svg class="shrink-0" width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="9" cy="9" r="6.5" stroke="#6B6B6B" stroke-width="1.667"/>
                    <path d="M13.75 13.75L17.5 17.5" stroke="#6B6B6B" stroke-width="1.667" stroke-linecap="round"/>
                </svg>
                <input type="text" placeholder="<?= esc_attr($functie_ph) ?>" aria-label="<?= esc_attr($functie_ph) ?>"
                       class="flex-1 min-w-0 bg-transparent border-0 outline-none font-medium text-base text-dark placeholder:text-dark/50">
            </div>

            <!-- Locatie -->
            <div class="flex-1 flex items-center gap-3 h-12 px-4 bg-cream rounded-[20px]">
                <svg class="shrink-0" width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                    <path d="M16.667 8.333c0 4.167-6.667 10-6.667 10s-6.667-5.833-6.667-10a6.667 6.667 0 1 1 13.334 0Z" stroke="#6B6B6B" stroke-width="1.667" stroke-linejoin="round"/>
                    <circle cx="10" cy="8.333" r="2.5" stroke="#6B6B6B" stroke-width="1.667"/>
                </svg>
                <input type="text" placeholder="<?= esc_attr($locatie_ph) ?>" aria-label="<?= esc_attr($locatie_ph) ?>"
                       class="flex-1 min-w-0 bg-transparent border-0 outline-none font-medium text-base text-dark placeholder:text-dark/50">
            </div>

            <!-- Search button -->
            <button type="button"
                    class="shrink-0 h-12 px-8 rounded-full bg-green-dark text-white font-medium text-base whitespace-nowrap cursor-pointer transition-[filter] duration-(--duration-fast) ease-(--ease) hover:brightness-90">
                <?= esc_html($button_label) ?>
            </button>

        </div>

        <!-- Quick filters (visual only) -->
        <?php if ($filters) : ?>
        <div class="flex flex-wrap items-center justify-center gap-2">
            <?php if ($filters_label) : ?>
            <span class="text-gray font-normal text-[14px] leading-5 tracking-[-0.15px] mr-1"><?= esc_html($filters_label) ?></span>
            <?php endif; ?>
            <?php
            $chip_class = 'inline-flex items-center h-8.5 px-4 rounded-full bg-[#F8F7F4] border border-black/8 text-dark font-medium text-[14px] leading-5 tracking-[-0.15px] cursor-pointer transition-colors duration-(--duration-fast) ease-(--ease) hover:border-black/20';
            foreach ($filters as $chip) :
                $label = is_array($chip) ? ($chip['label'] ?? '') : $chip;
                if ($label === '') continue;
                $link = is_array($chip) ? ($chip['link'] ?? '') : '';
                $url    = is_array($link) ? ($link['url'] ?? '') : '';
                $target = is_array($link) ? ($link['target'] ?? '') : '';
                ?>
                <?php if ($url) : ?>
                <a href="<?= esc_url($url) ?>"<?= $target ? ' target="' . esc_attr($target) . '"' : '' ?> class="<?= $chip_class ?>"><?= esc_html($label) ?></a>
                <?php else : ?>
                <button type="button" class="<?= $chip_class ?>"><?= esc_html($label) ?></button>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    </div>
</section>
