<?php

function pd_heading_block(array $args = []): void {
    $label             = $args['label']             ?? '';
    $heading           = $args['heading']           ?? '';
    $subheading        = $args['subheading']        ?? '';
    $cta               = $args['cta']               ?? [];
    $centered          = $args['centered']          ?? false;
    $label_class       = $args['label_class']       ?? '';
    $heading_class     = $args['heading_class']     ?? '';
    $subheading_class  = $args['subheading_class']  ?? '';
    $cta_class         = $args['cta_class']         ?? '';
    $container_class   = $args['container_class']   ?? '';
    $container_style   = $args['container_style']   ?? '';
    $dot_color         = $args['dot_color']         ?? '';   // '' | 'green' | 'white' — colour of the bullet dot before the label
    $dot_style         = $args['dot_style']         ?? '';   // inline style override for the dot (e.g. 'background-color:#f00')
    $heading_max_width = $args['heading_max_width'] ?? 0;    // px — max width clamp for the heading (0 = no clamp)
    $decoration        = $args['decoration']        ?? '';   // raw HTML/SVG rendered inline after the heading text
    $decoration_class  = $args['decoration_class']  ?? '';   // extra Tailwind classes for the decoration wrapper span
    $heading_html      = $args['heading_html']      ?? '';   // pre-built heading HTML (caller must sanitize); overrides $heading + $decoration

    $inherit_color = $container_style && str_contains($container_style, 'color:');
    $color_inherit = $inherit_color ? ' style="color:inherit"' : '';

    $wrap_class = $centered ? 'flex flex-col items-center text-center' : 'flex flex-col';
    $cta_align  = $centered ? 'self-center' : 'self-start';

    // Dot colour → Tailwind background utility
    $dot_class_map = ['green' => 'bg-green', 'white' => 'bg-white'];
    $dot_class     = $dot_class_map[$dot_color] ?? '';

    // Combine inline styles for the h2 (color-inherit + optional max-width)
    $h_styles = [];
    if ($inherit_color) {
        $h_styles[] = 'color:inherit';
    }
    if ($heading_max_width && is_numeric($heading_max_width)) {
        $h_styles[] = 'max-width:' . (int) $heading_max_width . 'px';
    }
    $heading_style_attr = $h_styles ? ' style="' . esc_attr(implode(';', $h_styles)) . '"' : '';
    ?>
    <div class="<?php echo $wrap_class; ?> <?php echo esc_attr($container_class); ?>" style="width:fit-content;align-self:flex-start;<?php echo esc_attr($container_style); ?>">
        <?php if ($label) : ?>
            <span class="inline-flex items-center gap-3 text-base font-body <?php echo $label_class; ?>"<?php echo $color_inherit; ?>>
                <?php if ($dot_class || $dot_style) : ?>
                    <span class="inline-block w-2.5 h-2.5 rounded-full <?php echo $dot_class; ?>"<?php if ($dot_style) echo ' style="' . esc_attr($dot_style) . '"'; ?>></span>
                <?php endif; ?>
                <?php echo esc_html($label); ?>
            </span>
        <?php endif; ?>
        <?php if ($heading || $heading_html) : ?>
            <h2 class="text-3xl md:text-5xl lg:text-6xl font-display <?php echo $label ? 'mt-8' : ''; ?> <?php echo $heading_class; ?>"<?php echo $heading_style_attr; ?>><?php
                if ($heading_html) {
                    echo $heading_html; // caller-sanitized HTML (e.g. highlighted word with SVG)
                } else {
                    if ($decoration) {
                        // Defaults apply when no custom class is supplied; otherwise the caller controls positioning.
                        $deco_class = $decoration_class
                            ? 'heading-block__decoration inline-block ' . $decoration_class
                            : 'heading-block__decoration inline-block align-middle ml-3';

                        // Keep the last word + decoration together in a nowrap inline-block
                        // group so they sit on the same line (and wrap together if the
                        // line is full). Prevents the decoration from being pushed onto
                        // its own line when the heading fits on one line but the
                        // decoration alone doesn't fit beside it.
                        $words     = preg_split('/\s+/', trim($heading));
                        $last_word = (string) array_pop($words);
                        $prefix    = $words ? implode(' ', $words) . ' ' : '';

                        // The base CSS layer assigns its own font-size/family to every span,
                        // so we have to explicitly opt back into inheritance from the h2.
                        $inherit_styles = 'font-size:inherit;font-family:inherit;font-weight:inherit;color:inherit;line-height:inherit;';
                        echo esc_html($prefix);
                        echo '<span style="display:inline-block;white-space:nowrap;' . $inherit_styles . '">';
                        echo esc_html($last_word);
                        echo '<span class="' . esc_attr($deco_class) . '" style="' . $inherit_styles . '">' . $decoration . '</span>';
                        echo '</span>';
                    } else {
                        echo esc_html($heading);
                    }
                }
            ?></h2>
        <?php endif; ?>
        <?php if ($subheading) : ?>
            <p class="text-base font-medium <?php echo $heading ? 'mt-7.5' : ''; ?> <?php echo $subheading_class; ?>"<?php echo $color_inherit; ?>><?php echo nl2br(esc_html($subheading)); ?></p>
        <?php endif; ?>
        <?php if (!empty($cta['url']) && !empty($cta['label'])) : ?>
            <a href="<?php echo esc_url($cta['url']); ?>" class="btn btn--primary btn--md <?php echo $cta_align; ?> <?php echo $subheading ? 'mt-10' : ''; ?> <?php echo $cta_class; ?>"><?php echo esc_html($cta['label']); ?></a>
        <?php endif; ?>
    </div>
    <?php
}
