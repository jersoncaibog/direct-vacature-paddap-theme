(function () {
    var KEY = 'pd_favorite_jobs';

    function getFavorites() {
        try { return JSON.parse(localStorage.getItem(KEY) || '[]'); } catch (e) { return []; }
    }

    function setFavorites(list) {
        try { localStorage.setItem(KEY, JSON.stringify(list)); } catch (e) {}
    }

    function isFavorited(id) {
        return getFavorites().some(function (j) { return j.id === id; });
    }

    function toggleFavorite(job) {
        var list = getFavorites();
        var idx  = list.findIndex(function (j) { return j.id === job.id; });
        if (idx === -1) { list.unshift(job); } else { list.splice(idx, 1); }
        setFavorites(list);
        return idx === -1; // true = added
    }

    function escHtml(str) {
        var d = document.createElement('div');
        d.appendChild(document.createTextNode(str || ''));
        return d.innerHTML;
    }

    // Canonical card builder — mirrors pd_job_card() PHP output
    function buildJobCard(job, favorited, variant) {
        var isFav   = favorited !== false; // default true when building from saved data
        var jobAttr = JSON.stringify(job).replace(/&/g, '&amp;').replace(/"/g, '&quot;');

        // 'overview' — the light card used on the job-overview page (mirrors the
        // pd_job_card() 'overview' branch exactly).
        if (variant === 'overview') {
            var ovLocSvg = '<svg class="shrink-0 text-dark" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12.4795 17.2706L15.8337 8.1665L6.72949 11.5206L10.5628 13.4373L12.4795 17.2706Z" stroke="currentColor" stroke-width="1.5"/><path d="M1.4585 11.9999C1.4585 14.7958 2.56914 17.4771 4.54608 19.454C6.52303 21.431 9.20434 22.5416 12.0002 22.5416C14.796 22.5416 17.4773 21.431 19.4543 19.454C21.4312 17.4771 22.5418 14.7958 22.5418 11.9999C22.5418 9.2041 21.4312 6.52279 19.4543 4.54584C17.4773 2.56889 14.796 1.45825 12.0002 1.45825C9.20434 1.45825 6.52303 2.56889 4.54608 4.54584C2.56914 6.52279 1.4585 9.2041 1.4585 11.9999Z" stroke="currentColor" stroke-width="1.5"/></svg>';
            var ovDvSvg  = '<svg class="shrink-0 text-dark" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M22.5418 11.9999C22.5418 17.8219 17.8221 22.5416 12.0002 22.5416C6.17816 22.5416 1.4585 17.8219 1.4585 11.9999C1.4585 6.17792 6.17816 1.45825 12.0002 1.45825" stroke="currentColor" stroke-width="1.5"/><path d="M22.3311 9.89087C22.1535 9.01591 21.8675 8.18031 21.4878 7.39868" stroke="currentColor" stroke-width="1.5"/><path d="M20.4335 5.67351C19.8338 4.87532 19.1235 4.16503 18.3252 3.56543" stroke="currentColor" stroke-width="1.5"/><path d="M16.6012 2.51307C15.8196 2.1333 14.9839 1.8473 14.1089 1.66968" stroke="currentColor" stroke-width="1.5"/><path d="M12 7.20825V11.9999L15.8333 15.8333" stroke="currentColor" stroke-width="1.5"/></svg>';
            var ovSalSvg = '<svg class="shrink-0 text-dark" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M1.4585 11.9999C1.4585 14.7957 2.56913 17.4771 4.54608 19.454C6.52302 21.4309 9.20434 22.5416 12.0002 22.5416C14.796 22.5416 17.4773 21.4309 19.4542 19.454C21.4312 17.4771 22.5418 14.7957 22.5418 11.9999C22.5418 9.2041 21.4312 6.52278 19.4542 4.54583C17.4773 2.56889 14.796 1.45825 12.0002 1.45825C9.20434 1.45825 6.52302 2.56889 4.54608 4.54583C2.56913 6.52278 1.4585 9.2041 1.4585 11.9999Z" stroke="currentColor" stroke-width="1.5"/><path d="M15.3222 16.804L14.8868 16.9594C11.4571 18.1843 7.84912 15.6417 7.84912 11.9998C7.84912 8.35798 11.4571 5.81537 14.8868 7.04027L15.3222 7.19576" stroke="currentColor" stroke-width="1.5"/><path d="M5.82324 13.677H11.5732" stroke="currentColor" stroke-width="1.5"/><path d="M5.82324 10.3228H11.5732" stroke="currentColor" stroke-width="1.5"/></svg>';
            var ovHeart  = '<svg class="job-card__heart-icon text-dark" width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg"><path class="job-card__heart-path" d="M16.0483 7.32956L17.9999 9.28125L19.9518 7.32938C21.4933 5.78788 23.5841 4.92188 25.7642 4.92188C30.304 4.92188 33.9842 8.60225 33.9842 13.1421C33.9842 15.3222 33.1182 17.4129 31.5767 18.9544L17.9999 32.5312L4.42322 18.9546C2.88166 17.4129 2.01562 15.322 2.01562 13.142C2.01562 8.60216 5.69588 4.92188 10.2357 4.92188C12.4158 4.92188 14.5067 5.78795 16.0483 7.32956Z" stroke="currentColor" stroke-width="1.5"/></svg>';

            var ovMeta = '';
            if (job.location)      ovMeta += '<li class="flex items-center gap-3">' + ovLocSvg + '<span class="text-base text-dark">' + escHtml(job.location) + '</span></li>';
            if (job.dienstverband) ovMeta += '<li class="flex items-center gap-3">' + ovDvSvg  + '<span class="text-base text-dark">' + escHtml(job.dienstverband) + '</span></li>';
            if (job.salary)        ovMeta += '<li class="flex items-center gap-3">' + ovSalSvg + '<span class="text-base text-dark">' + escHtml(job.salary) + '</span></li>';

            return '<article class="job-card job-card--light group relative bg-white rounded-[5px] flex flex-col h-full min-h-95' + (isFav ? ' job-card--favorited' : '') + ' transition-shadow duration-(--duration-base) ease-(--ease) hover:shadow-[12px_24px_48px_rgba(0,0,0,0.15)]" data-job="' + jobAttr + '">'
                + '<a href="' + escHtml(job.url) + '" class="flex flex-col gap-9 p-9 h-full no-underline flex-1">'
                + '<div class="flex flex-col gap-6">'
                + '<span class="block h-0.75 group-hover:h-3 w-full bg-dark group-hover:bg-green transition-[height,background-color] duration-(--duration-base) ease-(--ease)" aria-hidden="true"></span>'
                + '<div class="flex justify-between items-start gap-6">'
                + '<div class="flex flex-col min-w-0">'
                + '<h3 class="font-display text-[40px] font-extrabold uppercase text-dark leading-[0.95]! wrap-break-word m-0">' + escHtml(job.title) + '</h3>'
                + (job.uitgelicht ? '<span class="inline-flex items-center self-start p-1.5 bg-sage text-dark text-sm font-medium uppercase tracking-widest mt-6">UITGELICHT</span>' : '')
                + '</div>'
                + '<button class="job-card__heart-btn bg-transparent border-0 cursor-pointer p-0 shrink-0 transition-transform duration-(--duration-fast) ease-(--ease) hover:scale-[1.2]" aria-label="Bewaar vacature" data-favorite-btn>' + ovHeart + '</button>'
                + '</div>'
                + '</div>'
                + '<ul class="list-none m-0 p-0 flex flex-col gap-3 mt-auto">' + ovMeta + '</ul>'
                + '</a>'
                + '</article>';
        }

        if (variant === 'dark') {
            var locSvg  = '<svg class="text-green shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>';
            var clkSvg  = '<svg class="text-green shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z"/></svg>';
            var bagSvg  = '<svg class="text-green shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20 6h-4V4c0-1.11-.89-2-2-2h-4c-1.11 0-2 .89-2 2v2H4c-1.11 0-2 .89-2 2v11c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2zm-6 0h-4V4h4v2z"/></svg>';
            var salSvg  = '<svg class="text-green shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20 4H4c-1.11 0-2 .89-2 2v12c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/></svg>';
            var darkMeta = '';
            if (job.location)      darkMeta += '<div class="flex items-center gap-2">' + locSvg + '<span class="text-white text-sm">' + escHtml(job.location) + '</span></div>';
            if (job.hours)         darkMeta += '<div class="flex items-center gap-2">' + clkSvg + '<span class="text-white text-sm font-semibold">' + escHtml(job.hours) + '</span></div>';
            if (job.dienstverband) darkMeta += '<div class="flex items-center gap-2">' + bagSvg + '<span class="text-white text-sm">' + escHtml(job.dienstverband) + '</span></div>';
            if (job.salary)        darkMeta += '<div class="flex items-center gap-2">' + salSvg + '<span class="text-white text-sm">' + escHtml(job.salary) + '</span></div>';
            var darkHeart = '<svg class="job-card__heart-icon" width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg"><path class="job-card__heart-path" d="M16.0483 7.32956L17.9999 9.28125L19.9518 7.32938C21.4933 5.78788 23.5841 4.92188 25.7642 4.92188C30.304 4.92188 33.9842 8.60225 33.9842 13.1421C33.9842 15.3222 33.1182 17.4129 31.5767 18.9544L17.9999 32.5312L4.42322 18.9546C2.88166 17.4129 2.01562 15.322 2.01562 13.142C2.01562 8.60216 5.69588 4.92188 10.2357 4.92188C12.4158 4.92188 14.5067 5.78795 16.0483 7.32956Z" stroke="white" stroke-width="1.5"/></svg>';
            return '<a href="' + escHtml(job.url) + '" class="job-card job-card--dark' + (isFav ? ' job-card--favorited' : '') + ' bg-black p-8 flex flex-col no-underline cursor-pointer h-full transition-opacity duration-(--duration-base) ease-(--ease) hover:opacity-90" data-job="' + jobAttr + '">'
                + '<div class="flex justify-between items-start gap-4">'
                + '<span class="font-display text-2xl font-bold text-white leading-tight max-w-[85%] wrap-break-word">' + escHtml(job.title) + '</span>'
                + '<button class="job-card__heart-btn bg-transparent border-0 cursor-pointer p-0 shrink-0 mt-1 transition-transform duration-(--duration-fast) ease-(--ease) hover:scale-[1.2]" aria-label="Save job" data-favorite-btn>' + darkHeart + '</button>'
                + '</div>'
                + (job.excerpt ? '<p class="text-white text-sm leading-relaxed mt-8 max-w-[85%]">' + escHtml(job.excerpt) + '</p>' : '')
                + '<div class="mt-auto pt-10 flex flex-wrap gap-x-6 gap-y-3">' + darkMeta + '</div>'
                + '</a>';
        }

        var meta = '';
        if (job.location)      meta += '<li class="flex items-center gap-3 text-base text-dark"><span class="text-[20px] w-6 text-center">📍</span><span>' + escHtml(job.location) + '</span></li>';
        if (job.hours)         meta += '<li class="flex items-center gap-3 text-base text-dark"><span class="text-[20px] w-6 text-center">⏰</span><span>' + escHtml(job.hours) + '</span></li>';
        if (job.dienstverband) meta += '<li class="flex items-center gap-3 text-base text-dark"><span class="text-[20px] w-6 text-center">💼</span><span>' + escHtml(job.dienstverband) + '</span></li>';
        if (job.salary)        meta += '<li class="flex items-center gap-3 text-base text-dark"><span class="text-[20px] w-6 text-center">💵</span><span>' + escHtml(job.salary) + '</span></li>';

        var heartSvg = '<svg class="job-card__heart-icon text-dark" width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">'
            + '<path class="job-card__heart-path" d="M16.0483 7.32956L17.9999 9.28125L19.9518 7.32938C21.4933 5.78788 23.5841 4.92188 25.7642 4.92188C30.304 4.92188 33.9842 8.60225 33.9842 13.1421C33.9842 15.3222 33.1182 17.4129 31.5767 18.9544L17.9999 32.5312L4.42322 18.9546C2.88166 17.4129 2.01562 15.322 2.01562 13.142C2.01562 8.60216 5.69588 4.92188 10.2357 4.92188C12.4158 4.92188 14.5067 5.78795 16.0483 7.32956Z" stroke="currentColor" stroke-width="1.5"/>'
            + '</svg>';

        return '<a href="' + escHtml(job.url) + '" class="job-card' + (isFav ? ' job-card--favorited' : '') + ' bg-white h-full rounded-md p-7.5 flex flex-col gap-9 cursor-pointer no-underline transition-shadow duration-(--duration-base) ease-(--ease) hover:shadow-[0_12px_30px_rgba(26,26,26,0.08)]" data-job="' + jobAttr + '">'
            + '<div class="flex justify-between items-start gap-4">'
            + '<span class="font-display text-xl font-bold leading-tight text-black max-w-[80%] wrap-break-word">' + escHtml(job.title) + '</span>'
            + '<button class="job-card__heart-btn bg-transparent border-0 cursor-pointer p-0 shrink-0 leading-[0] transition-transform duration-[var(--duration-fast)] ease-(--ease) hover:scale-[1.2]" aria-label="Save job" data-favorite-btn>' + heartSvg + '</button>'
            + '</div>'
            + '<ul class="list-none m-0 p-0 flex flex-col gap-6.5 mt-auto">' + meta + '</ul>'
            + '</a>';
    }

    // Re-apply the favorited state to every favorite UI on the page from the
    // current localStorage — job cards (.job-card--favorited) and standalone
    // heart buttons such as the job-details sticky bar ([data-favorite-btn]
    // carrying its own data-job, marked with .is-favorited). Keeps duplicates
    // of the same job (card + sticky bar) in sync after any toggle.
    function refreshAll() {
        document.querySelectorAll('.job-card[data-job]').forEach(function (card) {
            try {
                var job = JSON.parse(card.getAttribute('data-job'));
                card.classList.toggle('job-card--favorited', !!(job.id && isFavorited(job.id)));
            } catch (e) {}
        });
        // Compact cards (.rj-card) carry data-job on the <article> and use the
        // .rj-card--favorited class for the filled-heart state.
        document.querySelectorAll('.rj-card[data-job]').forEach(function (card) {
            try {
                var job = JSON.parse(card.getAttribute('data-job'));
                card.classList.toggle('rj-card--favorited', !!(job.id && isFavorited(job.id)));
            } catch (e) {}
        });
        document.querySelectorAll('[data-favorite-btn][data-job]').forEach(function (btn) {
            if (btn.closest('.job-card')) return; // card hearts handled above
            try {
                var job = JSON.parse(btn.getAttribute('data-job'));
                btn.classList.toggle('is-favorited', !!(job.id && isFavorited(job.id)));
            } catch (e) {}
        });
    }

    function init() {
        refreshAll();

        document.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-favorite-btn]');
            if (!btn) return;
            e.preventDefault();
            e.stopPropagation();

            // Job data lives on the enclosing card, or on the button itself for
            // standalone hearts (e.g. the job-details sticky bar).
            var card   = btn.closest('.job-card, .rj-card');
            var source = card || btn;
            if (!source || !source.getAttribute('data-job')) return;

            try {
                var job   = JSON.parse(source.getAttribute('data-job'));
                var added = toggleFavorite(job);
                refreshAll();
                btn.dispatchEvent(new CustomEvent('pd:favorite-toggled', {
                    bubbles: true,
                    detail:  { added: added, jobId: job.id },
                }));
            } catch (err) {
                console.error('[favorites] error:', err);
            }
        });
    }

    // Exposed for use by other scripts
    window.pdFavorites    = { get: getFavorites, has: isFavorited, toggle: toggleFavorite, refresh: refreshAll };
    window.pdBuildJobCard = buildJobCard;

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
