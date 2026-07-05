<?php

/* Content Details — the rich text body of a content post.
   The hero (image, title, eyebrow, intro) is handled by content-hero. */

$post_id = get_the_ID();
$content = get_field('content', $post_id);

if (!$content) return;

?>

<section class="bg-white">
    <div class="container container--lg">
        <div class="container__inner pt-15 pb-40">
            <div class="max-w-212 mx-auto">
                <div class="text-[18px] leading-8 text-dark flex flex-col gap-6">
                    <?php echo wp_kses_post($content); ?>
                </div>
            </div>
        </div>
    </div>
</section>
