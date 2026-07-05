<?php

function pd_job_card(array $args = []): void {
    $id            = $args['id']            ?? 0;
    $title         = $args['title']         ?? '';
    $excerpt       = $args['excerpt']       ?? '';
    $location      = $args['location']      ?? '';
    $hours         = $args['hours']         ?? '';
    $dienstverband = $args['dienstverband'] ?? '';
    $salary        = $args['salary']        ?? '';
    $uitgelicht    = (bool) ($args['uitgelicht'] ?? false);
    $url           = $args['url']           ?? '#';
    $variant       = $args['variant']       ?? '';

    $job_data = wp_json_encode([
        'id'            => (int) $id,
        'title'         => $title,
        'excerpt'       => $excerpt,
        'location'      => $location,
        'hours'         => $hours,
        'dienstverband' => $dienstverband,
        'salary'        => $salary,
        'uitgelicht'    => $uitgelicht,
        'url'           => $url,
    ]);

    if ($variant === 'overview') : ?>

    <article class="job-card job-card--light group relative bg-white rounded-[5px] flex flex-col h-full min-h-95
                    transition-shadow duration-(--duration-base) ease-(--ease) hover:shadow-[12px_24px_48px_rgba(0,0,0,0.15)]"
             data-job="<?php echo esc_attr($job_data); ?>">

        <a href="<?php echo esc_url($url); ?>"
           class="flex flex-col gap-9 p-9 h-full no-underline flex-1">

            <div class="flex flex-col gap-6">
                <span class="block h-0.75 group-hover:h-3 w-full bg-dark group-hover:bg-green transition-[height,background-color] duration-(--duration-base) ease-(--ease)" aria-hidden="true"></span>

                <div class="flex justify-between items-start gap-6">
                    <div class="flex flex-col min-w-0">
                        <h3 class="font-display text-[24px] leading-[1.05] lg:text-[40px] lg:leading-[0.95]! font-extrabold uppercase text-dark wrap-break-word m-0"><?php echo esc_html($title); ?></h3>
                        <?php if ($uitgelicht) : ?>
                        <span class="inline-flex items-center self-start p-1.5 bg-sage text-dark text-sm font-medium uppercase tracking-widest mt-6">UITGELICHT</span>
                        <?php endif; ?>
                    </div>
                    <button class="job-card__heart-btn bg-transparent border-0 cursor-pointer p-0 shrink-0
                                   transition-transform duration-(--duration-fast) ease-(--ease) hover:scale-[1.2]"
                            aria-label="Bewaar vacature" data-favorite-btn>
                        <svg class="job-card__heart-icon text-dark" width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path class="job-card__heart-path" d="M16.0483 7.32956L17.9999 9.28125L19.9518 7.32938C21.4933 5.78788 23.5841 4.92188 25.7642 4.92188C30.304 4.92188 33.9842 8.60225 33.9842 13.1421C33.9842 15.3222 33.1182 17.4129 31.5767 18.9544L17.9999 32.5312L4.42322 18.9546C2.88166 17.4129 2.01562 15.322 2.01562 13.142C2.01562 8.60216 5.69588 4.92188 10.2357 4.92188C12.4158 4.92188 14.5067 5.78795 16.0483 7.32956Z" stroke="currentColor" stroke-width="1.5"/>
                        </svg>
                    </button>
                </div>
            </div>

            <ul class="list-none m-0 p-0 flex flex-col gap-3 mt-auto">
                <?php if ($location) : ?>
                <li class="flex items-center gap-3">
                    <svg class="shrink-0 text-dark" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12.4795 17.2706L15.8337 8.1665L6.72949 11.5206L10.5628 13.4373L12.4795 17.2706Z" stroke="currentColor" stroke-width="1.5"/><path d="M1.4585 11.9999C1.4585 14.7958 2.56914 17.4771 4.54608 19.454C6.52303 21.431 9.20434 22.5416 12.0002 22.5416C14.796 22.5416 17.4773 21.431 19.4543 19.454C21.4312 17.4771 22.5418 14.7958 22.5418 11.9999C22.5418 9.2041 21.4312 6.52279 19.4543 4.54584C17.4773 2.56889 14.796 1.45825 12.0002 1.45825C9.20434 1.45825 6.52303 2.56889 4.54608 4.54584C2.56914 6.52279 1.4585 9.2041 1.4585 11.9999Z" stroke="currentColor" stroke-width="1.5"/></svg>
                    <span class="text-base text-dark"><?php echo esc_html($location); ?></span>
                </li>
                <?php endif; ?>
                <?php if ($dienstverband) : ?>
                <li class="flex items-center gap-3">
                    <svg class="shrink-0 text-dark" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M22.5418 11.9999C22.5418 17.8219 17.8221 22.5416 12.0002 22.5416C6.17816 22.5416 1.4585 17.8219 1.4585 11.9999C1.4585 6.17792 6.17816 1.45825 12.0002 1.45825" stroke="currentColor" stroke-width="1.5"/><path d="M22.3311 9.89087C22.1535 9.01591 21.8675 8.18031 21.4878 7.39868" stroke="currentColor" stroke-width="1.5"/><path d="M20.4335 5.67351C19.8338 4.87532 19.1235 4.16503 18.3252 3.56543" stroke="currentColor" stroke-width="1.5"/><path d="M16.6012 2.51307C15.8196 2.1333 14.9839 1.8473 14.1089 1.66968" stroke="currentColor" stroke-width="1.5"/><path d="M12 7.20825V11.9999L15.8333 15.8333" stroke="currentColor" stroke-width="1.5"/></svg>
                    <span class="text-base text-dark"><?php echo esc_html($dienstverband); ?></span>
                </li>
                <?php endif; ?>
                <?php if ($salary) : ?>
                <li class="flex items-center gap-3">
                    <svg class="shrink-0 text-dark" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M1.4585 11.9999C1.4585 14.7957 2.56913 17.4771 4.54608 19.454C6.52302 21.4309 9.20434 22.5416 12.0002 22.5416C14.796 22.5416 17.4773 21.4309 19.4542 19.454C21.4312 17.4771 22.5418 14.7957 22.5418 11.9999C22.5418 9.2041 21.4312 6.52278 19.4542 4.54583C17.4773 2.56889 14.796 1.45825 12.0002 1.45825C9.20434 1.45825 6.52302 2.56889 4.54608 4.54583C2.56913 6.52278 1.4585 9.2041 1.4585 11.9999Z" stroke="currentColor" stroke-width="1.5"/><path d="M15.3222 16.804L14.8868 16.9594C11.4571 18.1843 7.84912 15.6417 7.84912 11.9998C7.84912 8.35798 11.4571 5.81537 14.8868 7.04027L15.3222 7.19576" stroke="currentColor" stroke-width="1.5"/><path d="M5.82324 13.677H11.5732" stroke="currentColor" stroke-width="1.5"/><path d="M5.82324 10.3228H11.5732" stroke="currentColor" stroke-width="1.5"/></svg>
                    <span class="text-base text-dark"><?php echo esc_html($salary); ?></span>
                </li>
                <?php endif; ?>
            </ul>

        </a>

    </article>

    <?php elseif ($variant === 'dark') : ?>

    <a href="<?php echo esc_url($url); ?>"
       class="job-card job-card--dark bg-black p-8 flex flex-col no-underline cursor-pointer h-full
              transition-opacity duration-(--duration-base) ease-(--ease) hover:opacity-90"
       data-job="<?php echo esc_attr($job_data); ?>">

        <div class="flex justify-between items-start gap-4">
            <span class="font-display text-2xl font-bold text-white leading-tight max-w-[85%] wrap-break-word"><?php echo esc_html($title); ?></span>
            <button class="job-card__heart-btn bg-transparent border-0 cursor-pointer p-0 shrink-0 mt-1
                           transition-transform duration-(--duration-fast) ease-(--ease) hover:scale-[1.2]"
                    aria-label="Save job"
                    data-favorite-btn>
                <svg class="job-card__heart-icon" width="27" height="24" viewBox="0 0 27 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path class="job-card__heart-path" d="M15.625 3.40527C17.7261 1.203 20.9745 0.878917 23.1865 2.60156L23.3975 2.77539C25.9674 5.00463 26.1868 8.982 24.0273 11.5039L23.8105 11.7432L13.6064 22.4463C13.5643 22.4904 13.5264 22.4999 13.498 22.5C13.4696 22.5 13.431 22.4906 13.3887 22.4463L3.18457 11.7432C0.802212 9.24001 0.950797 5.07632 3.60352 2.77539C5.81615 0.859874 9.21218 1.13274 11.375 3.4043L11.377 3.40527L12.416 4.49316L13.5 5.62891L14.585 4.49316L15.624 3.40527H15.625Z" stroke="white" stroke-width="3"/>
                </svg>
            </button>
        </div>

        <?php if ($excerpt) : ?>
        <p class="text-white text-sm leading-relaxed mt-8 max-w-[85%]"><?php echo esc_html($excerpt); ?></p>
        <?php endif; ?>

        <div class="mt-auto pt-10 flex flex-wrap gap-x-6 gap-y-3">
            <?php if ($location) : ?>
            <div class="flex items-center gap-2">
                <svg class="text-green shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                <span class="text-white text-sm"><?php echo esc_html($location); ?></span>
            </div>
            <?php endif; ?>
            <?php if ($hours) : ?>
            <div class="flex items-center gap-2">
                <svg class="text-green shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z"/></svg>
                <span class="text-white text-sm font-semibold"><?php echo esc_html($hours); ?></span>
            </div>
            <?php endif; ?>
            <?php if ($dienstverband) : ?>
            <div class="flex items-center gap-2">
                <svg class="text-green shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20 6h-4V4c0-1.11-.89-2-2-2h-4c-1.11 0-2 .89-2 2v2H4c-1.11 0-2 .89-2 2v11c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2zm-6 0h-4V4h4v2z"/></svg>
                <span class="text-white text-sm"><?php echo esc_html($dienstverband); ?></span>
            </div>
            <?php endif; ?>
            <?php if ($salary) : ?>
            <div class="flex items-center gap-2">
                <svg class="text-green shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20 4H4c-1.11 0-2 .89-2 2v12c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/></svg>
                <span class="text-white text-sm"><?php echo esc_html($salary); ?></span>
            </div>
            <?php endif; ?>
        </div>

    </a>

    <?php elseif ($variant === 'compact') :
        $card_class = 'rj-card' . ($uitgelicht ? ' rj-card--uitgelicht' : '');
    ?>

    <article class="<?php echo $card_class; ?>" data-job="<?php echo esc_attr($job_data); ?>">
        <a href="<?php echo esc_url($url); ?>" class="rj-card__link">
            <div class="rj-card__inner">
                <div class="rj-card__line" aria-hidden="true"></div>
                <div class="rj-card__info">
                    <span class="rj-card__title"><?php echo esc_html($title); ?></span>
                </div>
            </div>
        </a>
        <button class="rj-card__heart job-card__heart-btn" aria-label="Bewaar vacature" type="button" data-favorite-btn>
            <svg class="job-card__heart-icon text-dark" width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path class="job-card__heart-path" d="M16.0483 7.32956L17.9999 9.28125L19.9518 7.32938C21.4933 5.78788 23.5841 4.92188 25.7642 4.92188C30.304 4.92188 33.9842 8.60225 33.9842 13.1421C33.9842 15.3222 33.1182 17.4129 31.5767 18.9544L17.9999 32.5312L4.42322 18.9546C2.88166 17.4129 2.01562 15.322 2.01562 13.142C2.01562 8.60216 5.69588 4.92188 10.2357 4.92188C12.4158 4.92188 14.5067 5.78795 16.0483 7.32956Z" stroke="currentColor" stroke-width="1.5"/>
            </svg>
        </button>
    </article>

    <?php else : ?>

    <a href="<?php echo esc_url($url); ?>"
       class="job-card bg-white rounded-md p-7.5 flex flex-col gap-9 cursor-pointer no-underline
              transition-shadow duration-(--duration-base) ease-(--ease)
              hover:shadow-[0_12px_30px_rgba(26,26,26,0.08)] h-full"
       data-job="<?php echo esc_attr($job_data); ?>">

        <div class="flex justify-between items-start gap-4">
            <span class="font-display text-xl font-bold leading-tight text-black max-w-[80%] wrap-break-word"><?php echo esc_html($title); ?></span>
            <button class="job-card__heart-btn bg-transparent border-0 cursor-pointer p-0 shrink-0 leading-0
                           transition-transform duration-(--duration-fast) ease-(--ease)
                           hover:scale-[1.2]"
                    aria-label="Save job"
                    data-favorite-btn>
                <svg class="job-card__heart-icon text-dark" width="30" height="24" viewBox="0 0 30 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M16.8145 3.44824C19.132 1.20905 22.7876 0.850795 25.2734 2.63379L25.5107 2.81348C28.3029 5.04626 28.5244 8.95964 26.1973 11.4619L25.9639 11.7002L14.8945 22.4033C14.8334 22.4621 14.7453 22.5 14.6416 22.5C14.5638 22.4999 14.4948 22.4788 14.4395 22.4434L14.3887 22.4033L3.32031 11.7002C0.753242 9.21439 0.896829 5.11829 3.7793 2.81348C6.26539 0.829416 10.0889 1.13744 12.4746 3.44727L12.4766 3.44922L13.6035 4.53613L14.6445 5.54199L15.6865 4.53613L16.8135 3.44922L16.8145 3.44824Z" stroke="currentColor" stroke-width="3"/>
                </svg>

            </button>
        </div>

        <ul class="list-none m-0 p-0 flex flex-col gap-6.5 mt-auto">
            <?php if ($location) : ?>
                <li class="flex items-center gap-3 text-base text-dark">
                    <span class="text-[20px] w-6 text-center">📍</span>
                    <span><?php echo esc_html($location); ?></span>
                </li>
            <?php endif; ?>
            <?php if ($hours) : ?>
                <li class="flex items-center gap-3 text-base text-dark">
                    <span class="text-[20px] w-6 text-center">⏰</span>
                    <span><?php echo esc_html($hours); ?></span>
                </li>
            <?php endif; ?>
            <?php if ($dienstverband) : ?>
                <li class="flex items-center gap-3 text-base text-dark">
                    <span class="text-[20px] w-6 text-center">💼</span>
                    <span><?php echo esc_html($dienstverband); ?></span>
                </li>
            <?php endif; ?>
            <?php if ($salary) : ?>
                <li class="flex items-center gap-3 text-base text-dark">
                    <span class="text-[20px] w-6 text-center">💵</span>
                    <span><?php echo esc_html($salary); ?></span>
                </li>
            <?php endif; ?>
        </ul>

    </a>

    <?php endif;
}
