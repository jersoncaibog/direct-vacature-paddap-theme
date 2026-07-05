<?php

$heading           = get_field('heading')           ?: "Klanten en Collega's";
$heading_highlight = get_field('heading_highlight') ?: 'Aan het woord';
$testimonials      = get_field('testimonials')      ?: [];

// Sample fallback
if (empty($testimonials)) {
    $testimonials = [
        [
            'quote'  => 'Vanuit dit bedrijf word je geprikkeld om het beste uit jezelf te halen. Een goede begeleiding en nette afspraken zijn de basis.',
            'name'   => 'Voornaam Achternaam',
            'role'   => 'Functie of bedrijfsnaam',
            'avatar' => '',
        ],
        [
            'quote'  => 'Het RaaS-model heeft mijn effectiviteit enorm vergroot. Ik ben nu continu in gesprek met kandidaten, wat me in staat stelt om gericht te werken aan onze wervingsdoelen.',
            'name'   => 'Marloes Miedema',
            'role'   => 'Corporate Recruiter SalesValue',
            'avatar' => '',
        ],
        [
            'quote'  => 'Het is belangrijk om afwijzing niet als falen te zien, maar als een onderdeel van persoonlijke groei en ontwikkeling.',
            'name'   => 'Hélène Lockhorst',
            'role'   => 'Recruitement Marketeer',
            'avatar' => '',
        ],
    ];
}

?>

<section class="bg-dark">
    <div class="container container--lg">
        <div class="container__inner py-50.25">
            <div class="flex flex-col gap-18">

                <!-- Heading -->
                <h2 class="font-display uppercase text-white text-center m-0 w-full" style="font-size:52px;line-height:45px;">
                    <?php echo esc_html($heading); ?>
                    <?php if ($heading_highlight) : ?>
                        <span class="text-green" style="font-size:inherit;font-family:inherit;font-weight:inherit;line-height:inherit;text-transform:inherit;"><?php echo esc_html($heading_highlight); ?></span>
                    <?php endif; ?>
                </h2>

                <!-- Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <?php foreach ($testimonials as $t) :
                        $quote  = $t['quote']  ?? '';
                        $name   = $t['name']   ?? '';
                        $role   = $t['role']   ?? '';
                        $avatar = $t['avatar'] ?? '';
                    ?>
                        <div class="testi-card">
                            <div class="testi-card__inner">

                                <!-- Top: line + quote -->
                                <div class="flex flex-col gap-9">
                                    <div class="testi-card__line"></div>
                                    <p class="testi-card__quote m-0">&ldquo;<?php echo nl2br(esc_html($quote)); ?>&rdquo;</p>
                                </div>

                                <!-- Bottom: avatar + name/role -->
                                <div class="testi-card__author">
                                    <?php if ($avatar) : ?>
                                        <img src="<?php echo esc_url($avatar); ?>"
                                             alt="<?php echo esc_attr($name); ?>"
                                             class="testi-card__avatar">
                                    <?php else : ?>
                                        <div class="testi-card__avatar testi-card__avatar--placeholder"></div>
                                    <?php endif; ?>
                                    <div>
                                        <p class="testi-card__name m-0"><?php echo esc_html($name); ?></p>
                                        <p class="testi-card__role m-0"><?php echo esc_html($role); ?></p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>
    </div>
</section>
