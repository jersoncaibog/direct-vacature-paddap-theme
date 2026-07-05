<?php

$post_id      = get_the_ID();
$title        = get_field('title', $post_id)              ?: get_the_title();
// Sticky-bar location display uses the short "city" field only; the google-map
// "location" field is reserved for the travel-time module. No fallback — blank
// city means the location row is hidden.
$location = (string) get_field('city', $post_id);
$employment   = pd_first_term_name($post_id, 'dienstverband');
$salary       = get_field('salary', $post_id)             ?: '';
$description  = get_field('description', $post_id)        ?: '';
$cta_url      = get_permalink() . '#solliciteren';

// Favorite ("Bewaar vacature") — same job object + localStorage system the
// job cards use, so saving here syncs with the favorites overview page.
$card_json    = function_exists('pd_job_card_data') ? wp_json_encode(pd_job_card_data($post_id)) : '';

// Share — LinkedIn + WhatsApp, revealed on hover under the share button.
// The vacancy permalink is appended verbatim, mirroring the platforms' endpoints.
$share_url      = get_permalink($post_id);
$share_linkedin = 'https://www.linkedin.com/shareArticle?mini=true&url=' . $share_url;
$share_whatsapp = 'https://wa.me/?text=' . urlencode('Is deze vacature niet interessant voor jou? ') . $share_url;

// Recruiter is the first term of the 'recruiter' taxonomy. The display name is
// the first_name + last_name ACF fields (falls back to the term name); the rest
// of the contact details come from ACF term meta.
$contact = ['first' => '', 'last' => '', 'name' => '', 'role' => '', 'phone' => '', 'email' => '', 'photo' => ''];
$recruiter_terms = get_the_terms($post_id, 'recruiter');
if (!empty($recruiter_terms) && !is_wp_error($recruiter_terms)) {
    $term       = $recruiter_terms[0];
    $first_name = get_field('first_name', $term) ?: '';
    $last_name  = get_field('last_name',  $term) ?: '';
    $full_name  = trim($first_name . ' ' . $last_name);

    // Photo can come back as an ACF array, an attachment ID, or a URL — normalise to a URL string.
    $photo_raw = get_field('photo', $term);
    if (is_array($photo_raw)) {
        $photo_url = $photo_raw['url'] ?? '';
    } elseif (is_numeric($photo_raw)) {
        $photo_url = wp_get_attachment_image_url((int) $photo_raw, 'large') ?: '';
    } else {
        $photo_url = is_string($photo_raw) ? $photo_raw : '';
    }

    $contact = [
        'first' => $first_name,
        'last'  => $last_name,
        'name'  => $full_name !== '' ? $full_name : $term->name,
        'role'  => get_field('role',  $term) ?: '',
        'phone' => get_field('phone', $term) ?: '',
        'email' => get_field('email', $term) ?: '',
        'photo' => $photo_url,
    ];
}

/* ── Editable copy from Site Settings → Job Details Page Settings ─────── */
$jdps         = get_field('job_details_page', 'option') ?: [];
$jdps_hero    = is_array($jdps['hero'] ?? null) ? $jdps['hero'] : [];
$back_label   = ($jdps_hero['back_link_label']  ?? '') ?: 'Terug naar vacatures';
$share_head   = ($jdps_hero['share_heading']    ?? '') ?: 'Delen?';

/* ── Solliciteer direct modal (Site Settings → Job Details Page) ─────── */
$jdps_modal      = is_array($jdps['application_modal'] ?? null) ? $jdps['application_modal'] : [];
$modal_heading   = ($jdps_modal['heading'] ?? '')           ?: 'Solliciteer';
$modal_highlight = ($jdps_modal['heading_highlight'] ?? '') ?: 'direct';
$cta_label       = ($jdps_modal['cta_label'] ?? '') ?: (($jdps_hero['cta_button_label'] ?? '') ?: 'Direct solliciteren');
$modal_form_id   = (int) ($jdps_modal['form_id'] ?? 0);
if (!$modal_form_id && function_exists('pd_gf_id_by_title')) {
    $modal_form_id = (int) pd_gf_id_by_title('Direct Job Application Form');
}

$icon_location = '<svg width="13" height="17" viewBox="0 0 13 17" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M5.83199 16.657C0.913047 9.66314 0 8.94535 0 6.375C0 2.85417 2.91014 0 6.5 0C10.0899 0 13 2.85417 13 6.375C13 8.94535 12.087 9.66314 7.16801 16.657C6.84521 17.1143 6.15476 17.1143 5.83199 16.657ZM6.5 9.03125C7.99578 9.03125 9.20833 7.84201 9.20833 6.375C9.20833 4.90799 7.99578 3.71875 6.5 3.71875C5.00422 3.71875 3.79167 4.90799 3.79167 6.375C3.79167 7.84201 5.00422 9.03125 6.5 9.03125Z" fill="white"/></svg>';
$icon_hours    = '<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M9 0.5C13.6956 0.5 17.5 4.30437 17.5 9C17.5 13.6956 13.6956 17.5 9 17.5C4.30437 17.5 0.5 13.6956 0.5 9C0.5 4.30437 4.30437 0.5 9 0.5ZM8.12891 2.9834C7.61344 2.98347 7.19358 3.40352 7.19336 3.91895V10.0273C7.19346 10.3236 7.33412 10.6027 7.57324 10.7803L7.57715 10.7832L10.7783 13.1094L10.7793 13.1104C11.1712 13.3934 11.7081 13.331 12.0244 12.9814L12.085 12.9072L12.0859 12.9053L13.1094 11.4971L13.1104 11.4951C13.4083 11.0823 13.3301 10.4966 12.9043 10.1885H12.9053L10.8066 8.66211V3.91895C10.8064 3.40352 10.3866 2.98347 9.87109 2.9834H8.12891Z" fill="white" stroke="white"/></svg>';
$icon_salary   = '<svg width="22" height="13" viewBox="0 0 22 13" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M20.9 0H1.1C0.492594 0 0 0.48513 0 1.08333V11.9167C0 12.5149 0.492594 13 1.1 13H20.9C21.5074 13 22 12.5149 22 11.9167V1.08333C22 0.48513 21.5074 0 20.9 0ZM1.65 11.375V9.20833C2.86516 9.20833 3.85 10.1783 3.85 11.375H1.65ZM1.65 3.79167V1.625H3.85C3.85 2.82174 2.86516 3.79167 1.65 3.79167ZM11 9.75C9.48097 9.75 8.25 8.29461 8.25 6.5C8.25 4.70505 9.48131 3.25 11 3.25C12.5187 3.25 13.75 4.70505 13.75 6.5C13.75 8.29529 12.5183 9.75 11 9.75ZM20.35 11.375H18.15C18.15 10.1783 19.1348 9.20833 20.35 9.20833V11.375ZM20.35 3.79167C19.1348 3.79167 18.15 2.82174 18.15 1.625H20.35V3.79167Z" fill="white"/></svg>';

?>

<section class="job-details"<?php if ($card_json) : ?> data-job="<?php echo esc_attr($card_json); ?>"<?php endif; ?>>

    <!-- ── Hero ──────────────────────────────────────────────────────── -->
    <div class="job-details__hero relative bg-cream flex flex-col lg:min-h-100 lg:flex-row lg:items-end">
        <div class="container container--lg">
            <div class="container__inner pt-24 pb-10 lg:pt-50.5 lg:pb-34">
                <h1 class="font-display font-extrabold text-[40px] leading-9! lg:text-[74px] lg:leading-14.5! uppercase text-dark m-0 max-w-265.75"><?php echo esc_html($title); ?></h1>
            </div>
        </div>

    <!-- ── Sticky bar — overlays the hero bottom on desktop; flows statically below the heading on mobile ── -->
    <div class="job-details__sticky-bar bg-cream static lg:absolute lg:bottom-0 lg:left-0 lg:right-0" id="jobStickyBar">
        <div class="container container--lg">
        <div class="container__inner flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 lg:gap-0 py-6 lg:py-0 lg:h-27">

            <!-- Info -->
            <div class="flex flex-wrap items-center gap-4 lg:gap-18">
                <?php if ($location) : ?>
                <div class="flex items-center gap-3">
                    <svg class="shrink-0" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12.4795 17.2706L15.8337 8.1665L6.72949 11.5206L10.5628 13.4373L12.4795 17.2706Z" stroke="var(--color-dark)" stroke-width="1.5"/><path d="M1.4585 11.9999C1.4585 14.7958 2.56914 17.4771 4.54608 19.454C6.52303 21.431 9.20434 22.5416 12.0002 22.5416C14.796 22.5416 17.4773 21.431 19.4543 19.454C21.4312 17.4771 22.5418 14.7958 22.5418 11.9999C22.5418 9.2041 21.4312 6.52279 19.4543 4.54584C17.4773 2.56889 14.796 1.45825 12.0002 1.45825C9.20434 1.45825 6.52303 2.56889 4.54608 4.54584C2.56914 6.52279 1.4585 9.2041 1.4585 11.9999Z" stroke="var(--color-dark)" stroke-width="1.5"/></svg>
                    <span class="text-base text-dark"><?php echo esc_html($location); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($employment) : ?>
                <div class="flex items-center gap-3">
                    <svg class="shrink-0" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M22.5418 11.9999C22.5418 17.8219 17.8221 22.5416 12.0002 22.5416C6.17816 22.5416 1.4585 17.8219 1.4585 11.9999C1.4585 6.17792 6.17816 1.45825 12.0002 1.45825" stroke="var(--color-dark)" stroke-width="1.5"/><path d="M22.3311 9.89087C22.1535 9.01591 21.8675 8.18031 21.4878 7.39868" stroke="var(--color-dark)" stroke-width="1.5"/><path d="M20.4335 5.67351C19.8338 4.87532 19.1235 4.16503 18.3252 3.56543" stroke="var(--color-dark)" stroke-width="1.5"/><path d="M16.6012 2.51307C15.8196 2.1333 14.9839 1.8473 14.1089 1.66968" stroke="var(--color-dark)" stroke-width="1.5"/><path d="M12 7.20825V11.9999L15.8333 15.8333" stroke="var(--color-dark)" stroke-width="1.5"/></svg>
                    <span class="text-base text-dark"><?php echo esc_html($employment); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($salary) : ?>
                <div class="flex items-center gap-3">
                    <svg class="shrink-0" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M1.4585 11.9999C1.4585 14.7957 2.56913 17.4771 4.54608 19.454C6.52302 21.4309 9.20434 22.5416 12.0002 22.5416C14.796 22.5416 17.4773 21.4309 19.4542 19.454C21.4312 17.4771 22.5418 14.7957 22.5418 11.9999C22.5418 9.2041 21.4312 6.52278 19.4542 4.54583C17.4773 2.56889 14.796 1.45825 12.0002 1.45825C9.20434 1.45825 6.52302 2.56889 4.54608 4.54583C2.56913 6.52278 1.4585 9.2041 1.4585 11.9999Z" stroke="var(--color-dark)" stroke-width="1.5"/><path d="M15.3222 16.804L14.8868 16.9594C11.4571 18.1843 7.84912 15.6417 7.84912 11.9998C7.84912 8.35798 11.4571 5.81537 14.8868 7.04027L15.3222 7.19576" stroke="var(--color-dark)" stroke-width="1.5"/><path d="M5.82324 13.677H11.5732" stroke="var(--color-dark)" stroke-width="1.5"/><path d="M5.82324 10.3228H11.5732" stroke="var(--color-dark)" stroke-width="1.5"/></svg>
                    <span class="text-base text-dark"><?php echo esc_html($salary); ?></span>
                </div>
                <?php endif; ?>
            </div>

            <!-- Buttons -->
            <div class="flex items-center gap-3">
                <button type="button"
                        data-favorite-btn
                        <?php if ($card_json) : ?>data-job="<?php echo esc_attr($card_json); ?>"<?php endif; ?>
                        class="w-15 h-15 flex items-center justify-center bg-mist/80 rounded-[5px] cursor-pointer transition-[background-color] duration-(--duration-fast) ease-(--ease) hover:bg-mist"
                        aria-label="Bewaar vacature">
                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path class="job-card__heart-path" d="M16.0483 7.32956L17.9999 9.28125L19.9518 7.32938C21.4933 5.78788 23.5841 4.92188 25.7642 4.92188C30.304 4.92188 33.9842 8.60225 33.9842 13.1421C33.9842 15.3222 33.1182 17.4129 31.5767 18.9544L17.9999 32.5312L4.42322 18.9546C2.88166 17.4129 2.01562 15.322 2.01562 13.142C2.01562 8.60216 5.69588 4.92188 10.2357 4.92188C12.4158 4.92188 14.5067 5.78795 16.0483 7.32956Z" stroke="var(--color-dark)" stroke-width="1.5"/>
                    </svg>
                </button>
                <div class="relative" data-share>
                    <button type="button"
                            data-share-toggle
                            class="w-15 h-15 flex items-center justify-center bg-mist/80 rounded-[5px] cursor-pointer transition-[background-color] duration-(--duration-fast) ease-(--ease) hover:bg-mist"
                            aria-label="Delen"
                            aria-haspopup="true"
                            aria-expanded="false">
                        <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M33.8125 27.3438C33.8125 30.1224 31.5599 32.375 28.7812 32.375C26.0026 32.375 23.75 30.1224 23.75 27.3438C23.75 26.6832 23.8772 26.0526 24.1087 25.4747C24.8505 23.6215 26.6631 22.3125 28.7812 22.3125C31.5599 22.3125 33.8125 24.5651 33.8125 27.3438Z" stroke="var(--color-dark)" stroke-width="1.5"/><path d="M11.8916 20.5879L24.1088 25.4748" stroke="var(--color-dark)" stroke-width="1.5"/><path d="M11.7793 16.5907L24.2212 10.7844" stroke="var(--color-dark)" stroke-width="1.5"/><path d="M33.8125 8.65625C33.8125 11.4349 31.5599 13.6875 28.7812 13.6875C26.7631 13.6875 25.0226 12.4993 24.2209 10.7844C23.9188 10.138 23.75 9.41686 23.75 8.65625C23.75 5.87756 26.0026 3.625 28.7812 3.625C31.5599 3.625 33.8125 5.87756 33.8125 8.65625Z" stroke="var(--color-dark)" stroke-width="1.5"/><path d="M12.25 18.7188C12.25 19.3793 12.1227 20.0099 11.8914 20.5878C11.1494 22.441 9.33696 23.75 7.21875 23.75C4.44006 23.75 2.1875 21.4974 2.1875 18.7188C2.1875 15.9401 4.44006 13.6875 7.21875 13.6875C9.23683 13.6875 10.9774 14.8757 11.7791 16.5905C12.0812 17.237 12.25 17.9582 12.25 18.7188Z" stroke="var(--color-dark)" stroke-width="1.5"/>
                        </svg>
                    </button>

                    <!-- Share targets — revealed on hover/focus/tap (see script below) -->
                    <div data-share-menu class="absolute top-full left-0 pt-2 hidden flex-col gap-2 z-20">
                        <a href="<?php echo esc_url($share_linkedin); ?>"
                           target="_blank" rel="noopener noreferrer"
                           class="w-15 h-15 flex items-center justify-center bg-mist/80 rounded-[5px] cursor-pointer no-underline transition-[background-color] duration-(--duration-fast) ease-(--ease) hover:bg-mist"
                           aria-label="Deel op LinkedIn">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="var(--color-dark)" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.86 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.8 0 0 .77 0 1.73v20.54C0 23.23.8 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/></svg>
                        </a>
                        <a href="<?php echo esc_url($share_whatsapp); ?>"
                           target="_blank" rel="noopener noreferrer"
                           class="w-15 h-15 flex items-center justify-center bg-mist/80 rounded-[5px] cursor-pointer no-underline transition-[background-color] duration-(--duration-fast) ease-(--ease) hover:bg-mist"
                           aria-label="Deel via WhatsApp">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="var(--color-dark)" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M.057 24l1.687-6.163a11.867 11.867 0 0 1-1.587-5.946C.16 5.335 5.495 0 12.05 0a11.817 11.817 0 0 1 8.413 3.488 11.824 11.824 0 0 1 3.48 8.414c-.003 6.557-5.338 11.892-11.893 11.892a11.9 11.9 0 0 1-5.688-1.448L.057 24zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884a9.86 9.86 0 0 0 1.515 5.26l-.999 3.648 3.973-1.039zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                        </a>
                    </div>
                </div>
                <a href="<?php echo esc_url($cta_url); ?>"
                   data-apply-open
                   class="min-h-15 px-6 py-3 flex-1 lg:flex-none min-w-0 inline-flex items-center justify-center text-center bg-green text-dark text-base font-medium uppercase tracking-widest rounded-[5px] no-underline transition-[filter] duration-(--duration-fast) ease-(--ease) hover:brightness-90">
                    <?php echo esc_html($cta_label); ?>
                </a>
            </div>

        </div>
        </div><!-- /.container__inner -->
        </div><!-- /.container -->
    </div><!-- /.job-details__sticky-bar -->

    </div><!-- /.job-details__hero -->

    <!-- ── Content ───────────────────────────────────────────────────── -->
    <div class="bg-white">
        <div class="container container--lg">
            <div class="container__inner pt-20 pb-30">

                <div class="grid grid-cols-1 lg:grid-cols-[1fr_335px] gap-10 lg:gap-25 items-start">

                    <!-- Main content -->
                    <div class="flex flex-col gap-10 text-dark">

                        <?php if ($description) : ?>
                            <div class="job-description text-[18px] leading-7 lg:text-[26px] lg:leading-normal font-medium text-dark"><?php echo wp_kses_post($description); ?></div>
                        <?php endif; ?>

                        <?php
                        $content = get_field('content', $post_id);
                        if ($content) :
                        ?>
                            <div class="job-content-block text-[18px] leading-8 text-dark flex flex-col gap-6">
                                <?php echo wp_kses_post($content); ?>
                            </div>
                        <?php endif; ?>

                        <!-- ── Vacature CTA card ──────────────────────────────── -->
                        <div class="rounded-[5px] bg-dark p-6 lg:p-9 flex mt-7.5">
                            <div class="flex flex-col gap-6 lg:gap-9 flex-1">

                                <!-- Top: line + heading -->
                                <div class="flex flex-col gap-6">
                                    <div class="h-[3px] w-full bg-sage"></div>
                                    <h2 class="font-display font-extrabold text-[28px] leading-8! lg:text-[52px] lg:leading-[0.87]! uppercase text-sage m-0">
                                        Solliciteer naar de functie <?php echo esc_html($title); ?>
                                    </h2>
                                </div>

                                <!-- Bottom: actions -->
                                <div class="flex flex-col lg:flex-row lg:items-center gap-4 lg:gap-6">

                                    <!-- Left group: CTA + share -->
                                    <div class="flex flex-wrap items-center gap-3">
                                        <a href="<?php echo esc_url($cta_url); ?>"
                                           data-apply-open
                                           class="h-15 px-6 inline-flex items-center justify-center bg-green text-dark text-base font-medium uppercase tracking-[0.1em] rounded-[5px] no-underline transition-[filter] duration-(--duration-fast) ease-(--ease) hover:brightness-90">
                                            Solliciteren
                                        </a>
                                        <div class="relative" data-share>
                                            <button type="button"
                                                    data-share-toggle
                                                    class="flex items-center gap-1.5 bg-transparent border-0 cursor-pointer p-0"
                                                    aria-label="Delen"
                                                    aria-haspopup="true"
                                                    aria-expanded="false">
                                                <span class="w-15 h-15 flex items-center justify-center rounded-[6px]" aria-hidden="true">
                                                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M33.8125 27.3438C33.8125 30.1224 31.5599 32.375 28.7812 32.375C26.0026 32.375 23.75 30.1224 23.75 27.3438C23.75 26.6832 23.8772 26.0526 24.1087 25.4747C24.8505 23.6215 26.6631 22.3125 28.7812 22.3125C31.5599 22.3125 33.8125 24.5651 33.8125 27.3438Z" stroke="white" stroke-width="1.5"/>
                                                        <path d="M11.8916 20.5879L24.1088 25.4748" stroke="white" stroke-width="1.5"/>
                                                        <path d="M11.7793 16.5909L24.2212 10.7847" stroke="white" stroke-width="1.5"/>
                                                        <path d="M33.8125 8.65625C33.8125 11.4349 31.5599 13.6875 28.7812 13.6875C26.7631 13.6875 25.0226 12.4993 24.2209 10.7844C23.9188 10.138 23.75 9.41686 23.75 8.65625C23.75 5.87756 26.0026 3.625 28.7812 3.625C31.5599 3.625 33.8125 5.87756 33.8125 8.65625Z" stroke="white" stroke-width="1.5"/>
                                                        <path d="M12.25 18.7188C12.25 19.3793 12.1227 20.0099 11.8914 20.5878C11.1494 22.441 9.33696 23.75 7.21875 23.75C4.44006 23.75 2.1875 21.4974 2.1875 18.7188C2.1875 15.9401 4.44006 13.6875 7.21875 13.6875C9.23683 13.6875 10.9774 14.8757 11.7791 16.5905C12.0812 17.237 12.25 17.9582 12.25 18.7188Z" stroke="white" stroke-width="1.5"/>
                                                    </svg>
                                                </span>
                                                <span class="text-base text-white">Deel de vacature</span>
                                            </button>

                                            <!-- Share targets — revealed on hover/focus/tap (see script below) -->
                                            <div data-share-menu class="absolute top-full left-0 pt-2 hidden flex-col gap-2 z-20">
                                                <a href="<?php echo esc_url($share_linkedin); ?>"
                                                   target="_blank" rel="noopener noreferrer"
                                                   class="w-15 h-15 flex items-center justify-center bg-mist/80 rounded-[5px] cursor-pointer no-underline transition-[background-color] duration-(--duration-fast) ease-(--ease) hover:bg-mist"
                                                   aria-label="Deel op LinkedIn">
                                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="var(--color-dark)" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.86 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.8 0 0 .77 0 1.73v20.54C0 23.23.8 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/></svg>
                                                </a>
                                                <a href="<?php echo esc_url($share_whatsapp); ?>"
                                                   target="_blank" rel="noopener noreferrer"
                                                   class="w-15 h-15 flex items-center justify-center bg-mist/80 rounded-[5px] cursor-pointer no-underline transition-[background-color] duration-(--duration-fast) ease-(--ease) hover:bg-mist"
                                                   aria-label="Deel via WhatsApp">
                                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="var(--color-dark)" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M.057 24l1.687-6.163a11.867 11.867 0 0 1-1.587-5.946C.16 5.335 5.495 0 12.05 0a11.817 11.817 0 0 1 8.413 3.488 11.824 11.824 0 0 1 3.48 8.414c-.003 6.557-5.338 11.892-11.893 11.892a11.9 11.9 0 0 1-5.688-1.448L.057 24zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884a9.86 9.86 0 0 0 1.515 5.26l-.999 3.648 3.973-1.039zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right group: referral -->
                                    <button type="button" class="flex items-center gap-1.5 bg-transparent border-0 cursor-pointer p-0">
                                        <span class="w-15 h-15 flex items-center justify-center rounded-[6px]" aria-hidden="true">
                                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M15.125 22.3125H17.2812C21.6478 22.3125 25.1875 18.7728 25.1875 14.4062C25.1875 10.0397 21.6478 6.5 17.2812 6.5H11.5312C7.16474 6.5 3.625 10.0397 3.625 14.4062C3.625 16.8614 4.74409 19.0551 6.5 20.5053" stroke="white" stroke-width="1.5"/>
                                                <path d="M20.875 14.4062H18.7188C14.3522 14.4062 10.8125 17.946 10.8125 22.3125C10.8125 26.679 14.3522 30.2188 18.7188 30.2188H24.4688C28.8353 30.2188 32.375 26.679 32.375 22.3125C32.375 19.8574 31.2559 17.6636 29.5 16.2135" stroke="white" stroke-width="1.5"/>
                                            </svg>
                                        </span>
                                        <span class="text-base text-white">Draag een collega aan</span>
                                    </button>

                                </div>

                            </div>
                        </div>

                    </div>

                    <!-- Sidebar -->
                    <div class="flex flex-col gap-3 sticky top-40">

                        <!-- Recruiter card -->
                        <div class="job-details__recruiter-card rounded-[5px] overflow-hidden h-101.25 bg-cover bg-center flex flex-col justify-end px-6 pb-9"
                             <?php if ($contact['photo']) : ?>
                             style="background-image: url('<?php echo esc_url($contact['photo']); ?>');"
                             <?php endif; ?>>

                            <div class="flex flex-col gap-6">
                                <?php if ($contact['name']) : ?>
                                <div class="flex flex-col gap-3">
                                    <h3 class="font-display font-extrabold text-[28px] leading-tight lg:text-[40px] lg:leading-[0.95]! uppercase text-white m-0"><?php
                                        if ($contact['first'] || $contact['last']) {
                                            echo esc_html($contact['first']) . '<br>' . esc_html($contact['last']);
                                        } else {
                                            echo esc_html($contact['name']);
                                        }
                                    ?></h3>
                                    <?php if ($contact['role']) : ?>
                                    <span class="text-base font-medium uppercase tracking-widest text-white"><?php echo esc_html($contact['role']); ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                            </div>

                        </div>

                        <!-- Contact buttons -->
                        <div class="flex items-center gap-3">
                            <?php if ($contact['email']) : ?>
                            <a href="mailto:<?php echo esc_attr($contact['email']); ?>"
                               class="flex-1 h-15 flex items-center justify-center bg-mist/80 rounded-[5px] no-underline transition-[background-color] duration-(--duration-fast) ease-(--ease) hover:bg-mist"
                               aria-label="Mail <?php echo esc_attr($contact['name']); ?>">
                                <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M2.1875 5.0625H33.8125V30.9375H2.1875V5.0625Z" stroke="var(--color-dark)" stroke-width="1.5"/>
                                    <path d="M2.1875 9.375L18 18L33.8125 9.375" stroke="var(--color-dark)" stroke-width="1.5"/>
                                </svg>
                            </a>
                            <?php endif; ?>
                            <?php if ($contact['phone']) : ?>
                            <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $contact['phone'])); ?>"
                               class="flex-1 h-15 flex items-center justify-center bg-mist/80 rounded-[5px] no-underline transition-[background-color] duration-(--duration-fast) ease-(--ease) hover:bg-mist"
                               aria-label="Bel <?php echo esc_attr($contact['name']); ?>">
                                <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M7.8995 4.97192L4.14258 5.422C4.3782 9.67554 5.57738 13.8857 7.74011 17.6974C8.95964 19.8466 10.4855 21.8693 12.3178 23.7016C14.1501 25.5338 16.1727 27.0597 18.322 28.2793C22.1337 30.442 26.3438 31.6412 30.5974 31.8768L31.0475 28.1199" stroke="var(--color-dark)" stroke-width="1.5"/>
                                    <path d="M7.74023 17.6972L14.302 13.7809L11.6565 4.52173L7.89962 4.97181" stroke="var(--color-dark)" stroke-width="1.5"/>
                                    <path d="M18.3223 28.2793L22.2386 21.7175L31.4978 24.363L31.0477 28.1199" stroke="var(--color-dark)" stroke-width="1.5"/>
                                </svg>
                            </a>
                            <?php endif; ?>
                        </div>

                    </div><!-- /.sidebar -->

                </div><!-- /.grid -->

            </div><!-- /.container__inner -->
        </div><!-- /.container -->
    </div><!-- /.bg-white -->

    <?php
    // Per-job pie chart ("Zo ziet je dag eruit") — hidden by default; only shows
    // when the "Toon pie chart" toggle is on for this job and parts exist.
    $pie_parts = get_field('pie_parts', $post_id) ?: [];
    if (get_field('show_pie_chart', $post_id) && !empty($pie_parts) && function_exists('pd_pie_chart')) {
        pd_pie_chart([
            'heading' => trim((string) get_field('pie_heading', $post_id)),
            'parts'   => $pie_parts,
        ]);
    }
    ?>

    <!-- ── Solliciteer direct modal ──────────────────────────────────── -->
    <div class="job-apply-modal fixed inset-0 z-[300] hidden items-center justify-center bg-black/50 p-4"
         id="jobApplyModal" role="dialog" aria-modal="true" aria-labelledby="jobApplyTitle" data-apply-modal>

        <div class="relative w-full max-w-[848px] max-h-[90vh] overflow-y-auto bg-white rounded-[5px] p-6 lg:p-12">

            <!-- Close -->
            <button type="button"
                    class="absolute top-4 right-4 lg:top-6 lg:right-6 w-10 h-10 flex items-center justify-center bg-transparent border-0 cursor-pointer text-dark transition-opacity duration-(--duration-fast) ease-(--ease) hover:opacity-60"
                    aria-label="Sluiten" data-apply-close>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 2L22 22M22 2L2 22" stroke="var(--color-dark)" stroke-width="1.5" stroke-linecap="round"/></svg>
            </button>

            <div class="flex flex-col gap-6 lg:gap-12">

                <h2 id="jobApplyTitle" class="font-display font-extrabold text-[32px] leading-9! lg:text-[52px] lg:leading-11.25! uppercase text-dark m-0">
                    <?php echo esc_html($modal_heading); ?> <span class="text-green"><?php echo esc_html($modal_highlight); ?></span>
                </h2>

                <div class="job-apply-modal__form">
                    <?php
                    if ($modal_form_id && function_exists('gravity_form')) {
                        echo do_shortcode('[gravityform id="' . $modal_form_id . '" title="false" description="false" ajax="true"]');
                    } else {
                        echo '<p class="text-base text-dark">Het sollicitatieformulier is momenteel niet beschikbaar.</p>';
                    }
                    ?>
                </div>

            </div>
        </div>
    </div>

</section>

<script>
// Solliciteer direct — modal open/close
(function () {
    var modal = document.getElementById('jobApplyModal');
    if (!modal) return;

    function open(e) {
        if (e) e.preventDefault();
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
    function close() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    document.querySelectorAll('[data-apply-open]').forEach(function (btn) {
        btn.addEventListener('click', open);
    });
    modal.querySelectorAll('[data-apply-close]').forEach(function (btn) {
        btn.addEventListener('click', close);
    });
    // Backdrop click (but not clicks inside the dialog)
    modal.addEventListener('click', function (e) {
        if (e.target === modal) close();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) close();
    });
})();

// Sticky bar — JS-driven fixed positioning (CSS sticky is killed by .entry-content flex context).
// Desktop only: on mobile the bar flows statically below the heading (see template),
// and the multi-row mobile layout is too tall to usefully pin to the viewport.
(function () {
    var bar = document.getElementById('jobStickyBar');
    if (!bar) return;

    var mql = window.matchMedia('(min-width: 1024px)');

    // Bar's natural distance from page top — computed once after DOM is ready
    var threshold = bar.getBoundingClientRect().top + window.scrollY;

    function update() {
        if (mql.matches && window.scrollY >= threshold) {
            bar.classList.add('job-details__sticky-bar--fixed');
        } else {
            bar.classList.remove('job-details__sticky-bar--fixed');
        }
    }

    window.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    update();
})();

// Share — reveal LinkedIn + WhatsApp under the share button. JS-driven so it
// works on hover, tap (touch) and keyboard focus, regardless of the
// hover-media query Tailwind gates `hover:` variants behind.
(function () {
    document.querySelectorAll('[data-share]').forEach(function (wrap) {
        var btn  = wrap.querySelector('[data-share-toggle]');
        var menu = wrap.querySelector('[data-share-menu]');
        if (!btn || !menu) return;

        function show() {
            menu.classList.remove('hidden');
            menu.classList.add('flex');
            btn.setAttribute('aria-expanded', 'true');
        }
        function hide() {
            menu.classList.add('hidden');
            menu.classList.remove('flex');
            btn.setAttribute('aria-expanded', 'false');
        }

        wrap.addEventListener('mouseenter', show);
        wrap.addEventListener('mouseleave', hide);

        // Tap / click toggles (touch devices have no hover)
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            if (menu.classList.contains('hidden')) show(); else hide();
        });

        // Keyboard focus
        wrap.addEventListener('focusin', show);
        wrap.addEventListener('focusout', function (e) {
            if (!wrap.contains(e.relatedTarget)) hide();
        });

        // Click outside closes
        document.addEventListener('click', function (e) {
            if (!wrap.contains(e.target)) hide();
        });
    });
})();

</script>
