document.addEventListener('DOMContentLoaded', () => {
    /* ── Mobile nav: flatten submenus into the top-level list ───────── */
    // On mobile, hoist each parent's children up as direct siblings right
    // after it — no nesting/indentation — but keep the parent item itself,
    // since it's a real destination link (e.g. Werkgevers), not just a trigger.
    if (window.innerWidth < 1024) {
        var navbar = document.querySelector('.main-header-navbar');
        if (navbar) {
            Array.from(navbar.querySelectorAll('.menu-item-has-children')).forEach(function (parentLi) {
                var subMenu = parentLi.querySelector('.sub-menu');
                if (!subMenu) return;
                // Move each child li right after the parent, preserving order.
                var insertAfter = parentLi;
                Array.from(subMenu.querySelectorAll(':scope > li')).forEach(function (subLi) {
                    insertAfter.parentNode.insertBefore(subLi, insertAfter.nextSibling);
                    insertAfter = subLi;
                });
            });
        }
    }

    /* ── Header height CSS var (used by mobile nav padding-top) ────── */
    var headerEl = document.querySelector('.header--absolute');
    function syncHeaderHeight() {
        if (headerEl) {
            document.documentElement.style.setProperty('--header-height', headerEl.offsetHeight + 'px');
        }
    }
    syncHeaderHeight();
    window.addEventListener('resize', syncHeaderHeight);

    /* ── Hamburger toggle ───────────────────────────────────────────── */
    var hamburger = document.querySelector('[data-menu-toggle]');
    var nav       = document.getElementById('main-nav');
    if (hamburger && nav) {
        hamburger.addEventListener('click', function () {
            var open = nav.classList.toggle('nav-open');
            hamburger.setAttribute('aria-expanded', open ? 'true' : 'false');
        });

        /* Close nav when clicking outside */
        document.addEventListener('click', function (e) {
            if (!nav.contains(e.target) && !hamburger.contains(e.target)) {
                nav.classList.remove('nav-open');
                hamburger.setAttribute('aria-expanded', 'false');
            }
        });
    }

    /* ── Auto-hide on scroll ────────────────────────────────────────────
       Hide the header when scrolling down, reveal it when scrolling up. The
       background is always cream; once scrolled a shadow is added (.is-scrolled). */
    var lastScroll   = window.pageYOffset || document.documentElement.scrollTop;
    var ticking      = false;
    var SHADOW_AT    = 10;   // px scrolled before the drop shadow kicks in
    var HIDE_AFTER   = 120;  // px scrolled before hiding is allowed at all
    var DELTA        = 5;    // ignore tiny scroll jitters

    function updateHeader() {
        ticking = false;
        if (!headerEl) return;

        var current = window.pageYOffset || document.documentElement.scrollTop;

        headerEl.classList.toggle('is-scrolled', current > SHADOW_AT);

        if (Math.abs(current - lastScroll) < DELTA) return;

        if (current <= HIDE_AFTER) {
            headerEl.classList.remove('is-hidden');
        } else if (current > lastScroll) {
            /* Scrolling down — hide, and collapse an open mobile nav. */
            headerEl.classList.add('is-hidden');
            if (nav && nav.classList.contains('nav-open')) {
                nav.classList.remove('nav-open');
                if (hamburger) hamburger.setAttribute('aria-expanded', 'false');
            }
        } else {
            /* Scrolling up — reveal. */
            headerEl.classList.remove('is-hidden');
        }

        lastScroll = current;
    }

    window.addEventListener('scroll', function () {
        if (!ticking) {
            window.requestAnimationFrame(updateHeader);
            ticking = true;
        }
    }, { passive: true });

    updateHeader();
});
