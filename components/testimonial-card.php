<?php

function pd_testimonial_card(array $args = []): void
{
    $quote    = $args['quote']    ?? '';
    $body     = $args['body']     ?? '';
    $avatar   = $args['avatar']   ?? '';
    $name     = $args['name']     ?? '';
    $role     = $args['role']     ?? '';
    $bg_color = $args['bg_color'] ?? '';

    $card_style = $bg_color ? 'background-color:' . esc_attr($bg_color) . ';' : '';
?>
    <figure class="<?= $bg_color ? '' : 'bg-accent-light' ?> rounded-lg p-7.5 flex flex-col h-full"<?php if ($card_style) : ?> style="<?= $card_style ?>"<?php endif; ?>>

        <?php if ($quote) : ?>
            <blockquote class="font-display max-w-117.5 font-bold text-xl text-primary leading-tight">&ldquo;<?php echo esc_html(trim($quote, '""\'"')); ?>&rdquo;</blockquote>
        <?php endif; ?>

        <?php if ($body) : ?>
            <p class="text-base text-dark leading-normal mt-7.5">&ldquo;<?php echo nl2br(esc_html(trim($body, '""\'"'))); ?>&rdquo;</p>
        <?php endif; ?>

        <?php if ($name) : ?>
            <figcaption class="flex items-center gap-3.5 mt-10">
                <?php if ($avatar) : ?>
                    <img src="<?php echo esc_url($avatar); ?>" alt="<?php echo esc_attr($name); ?>" class="w-10 h-10 rounded-full object-cover shrink-0">
                <?php else : ?>
                    <div class="w-10 h-10 rounded-full bg-primary-mid shrink-0" aria-hidden="true"></div>
                <?php endif; ?>
                <div>
                    <cite class="font-body font-normal text-base text-primary not-italic"><?php echo esc_html($name); ?></cite>
                    <?php if ($role) : ?>
                        <p class="font-lato font-medium text-xs text-primary leading-none! mt-1"><?php echo esc_html($role); ?></p>
                    <?php endif; ?>
                </div>
            </figcaption>
        <?php endif; ?>

    </figure>
<?php
}
