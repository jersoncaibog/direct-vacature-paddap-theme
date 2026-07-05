<?php

function pd_job_card_scroll(array $args = []): void {
    $jobs            = $args['jobs']            ?? [];
    $show_arrows     = $args['show_arrows']     ?? true;
    $container_class = $args['container_class'] ?? '';
    $card_class      = $args['card_class']      ?? 'min-w-80 max-w-80 shrink-0';

    if (empty($jobs)) return;
    ?>
    <div class="job-card-scroll <?php echo esc_attr($container_class); ?>" data-job-scroll-block>

        <?php if ($show_arrows) : ?>
            <div class="flex justify-end gap-3 mb-5">
                <button class="job-card-scroll__chevron w-12 h-12 rounded-full border-2 border-primary text-primary flex items-center justify-center cursor-pointer bg-transparent transition-colors duration-(--duration-base) ease-(--ease) hover:bg-primary hover:text-white"
                        data-scroll-prev
                        aria-label="Vorige">
                    <svg width="9" height="15" viewBox="0 0 9 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7.5 1.5L1.5 7.5L7.5 13.5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <button class="job-card-scroll__chevron w-12 h-12 rounded-full border-2 border-primary text-primary flex items-center justify-center cursor-pointer bg-transparent transition-colors duration-(--duration-base) ease-(--ease) hover:bg-primary hover:text-white"
                        data-scroll-next
                        aria-label="Volgende">
                    <svg width="9" height="15" viewBox="0 0 9 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.5 1.5L7.5 7.5L1.5 13.5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
        <?php endif; ?>

        <div class="job-card-scroll__row flex gap-5 overflow-x-auto pb-2" data-scroll-container>
            <?php foreach ($jobs as $job) : ?>
                <div class="<?php echo esc_attr($card_class); ?>">
                    <?php pd_job_card($job); ?>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
    <?php
}
