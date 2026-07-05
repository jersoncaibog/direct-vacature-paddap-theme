<?php

function pd_usp_card(array $args = []): void {
    $icon            = $args['icon']            ?? '';
    $title           = $args['title']           ?? '';
    $description     = $args['description']     ?? '';
    $container_class = $args['container_class'] ?? '';
    ?>
    <div class="bg-white rounded-sm p-7.5 flex flex-col h-full <?= esc_attr($container_class) ?>">

        <div class="w-13 h-13 flex items-center justify-center bg-primary-mid rounded-xs shrink-0 text-white">
            <?php if ($icon) : ?>
                <img src="<?php echo esc_url($icon); ?>" alt="" class="w-10 h-10 object-contain">
            <?php else : ?>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 12C14.21 12 16 10.21 16 8C16 5.79 14.21 4 12 4C9.79 4 8 5.79 8 8C8 10.21 9.79 12 12 12ZM12 14C9.33 14 4 15.34 4 18V20H20V18C20 15.34 14.67 14 12 14Z" fill="currentColor"/>
                </svg>
            <?php endif; ?>
        </div>

        <?php if ($title) : ?>
            <p class="font-display font-bold text-lg text-primary mt-32.5"><?php echo esc_html($title); ?></p>
        <?php endif; ?>

        <?php if ($description) : ?>
            <p class="text-base text-dark leading-normal mt-5"><?php echo nl2br(esc_html($description)); ?></p>
        <?php endif; ?>

    </div>
    <?php
}
