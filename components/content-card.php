<?php

function pd_content_card(array $item, bool $hidden = false): void {
    $date        = $item['date']        ?? '';
    $category    = $item['category']    ?? '';
    $title       = $item['title']       ?? '';
    $description = $item['description']  ?? '';
    $image       = $item['image']       ?? '';
    $url         = $item['url']         ?? '#';

    $meta = implode(' • ', array_filter([$date, $category]));

    $bg_style = $image ? 'background-image:url(' . esc_url($image) . ');' : '';
    ?>
    <a href="<?= esc_url($url) ?>"
       class="content-card group flex flex-col overflow-hidden h-full"
       <?php if ($hidden) : ?>hidden <?php endif; ?>data-content-card>

        <div class="content-card__media relative overflow-hidden w-full h-40 bg-gray-200">
            <div class="absolute inset-0 bg-cover bg-center transition-transform duration-400 ease-out group-hover:scale-110"
                 style="<?= $bg_style ?>"></div>
        </div>

        <div class="bg-black flex flex-col flex-1 p-6">
            <?php if ($meta) : ?>
                <p class="text-green text-sm font-medium"><?= esc_html($meta) ?></p>
            <?php endif; ?>
            <?php if ($title) : ?>
                <h3 class="text-white font-display font-bold text-xl leading-tight mt-3"><?= esc_html($title) ?></h3>
            <?php endif; ?>
            <?php if ($description) : ?>
                <p class="text-white/70 text-sm leading-snug mt-3"><?= nl2br(esc_html($description)) ?></p>
            <?php endif; ?>
        </div>
    </a>
    <?php
}
