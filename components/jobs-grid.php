<?php

function pd_jobs_grid(array $args = []): void {
    $jobs             = $args['jobs']             ?? [];
    $show_cta_banner  = $args['show_cta_banner']  ?? true;
    $cta_banner_image = $args['cta_banner_image'] ?? '';
    $extra_attrs      = $args['grid_attrs']        ?? '';
    $empty_message    = $args['empty_message']     ?? '';

    $first_batch  = $show_cta_banner ? array_slice($jobs, 0, 4) : $jobs;
    $second_batch = $show_cta_banner ? array_slice($jobs, 4)    : [];
    ?>
    <div class="jobs-grid mt-10"<?php if ($extra_attrs) echo ' ' . $extra_attrs; ?>>

        <?php if ($empty_message) : ?>
        <div class="jobs-grid__empty" data-jobs-empty<?php echo !empty($jobs) ? ' hidden' : ''; ?>>
            <p class="text-base text-dark"><?php echo esc_html($empty_message); ?></p>
        </div>
        <?php endif; ?>

        <?php if (!empty($first_batch)) : ?>
        <div class="job-overview-jobs__grid grid grid-cols-1 md:grid-cols-2 gap-7.5 mt-10" data-jobs-first>
            <?php foreach ($first_batch as $job) : ?>
                <?php pd_job_card($job); ?>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if ($show_cta_banner) : ?>
        <div class="grid grid-cols-1 md:grid-cols-2 rounded-2xl overflow-hidden <?php echo !empty($first_batch) ? 'mt-7.5' : 'mt-10'; ?>" data-jobs-cta style="background: var(--color-forest);">
            <div class="flex flex-col p-8 md:p-12">
                <h3 class="font-display text-xl font-bold leading-tight text-white">Staat jou rol er niet tussen</h3>
                <p class="text-base leading-normal text-white/75 mt-7.5">Als begeleider binnen de GGZ ondersteun je cliënten bij hun dagelijkse structuur, herstel en zelfredzaamheid. Je werkt in een team dat kijkt naar mogelijkheden in plaats van beperkingen.</p>
                <a href="/open-sollicitatie" class="btn btn--tertiary btn--md self-start mt-10 w-fit">Meld je aan</a>
            </div>
            <div class="bg-forest bg-center bg-cover"<?php if ($cta_banner_image) : ?> style="background-image: url('<?php echo esc_url($cta_banner_image); ?>')"<?php endif; ?>></div>
        </div>
        <?php endif; ?>

        <?php /* Always render the second grid container — the filter JS uses it as
                 the injection point for filtered results, even if the SSR pass
                 has no overflow cards to put here. */ ?>
        <div class="job-overview-jobs__grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7.5 <?php echo !empty($second_batch) ? 'mt-7.5' : ''; ?>" data-jobs-second>
            <?php foreach ($second_batch as $job) : ?>
                <?php pd_job_card($job); ?>
            <?php endforeach; ?>
        </div>

    </div>
    <?php
}
