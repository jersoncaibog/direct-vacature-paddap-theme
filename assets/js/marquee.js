(function () {
    function initTicker(ticker) {
        if (ticker.dataset.marqueeInit) return;
        ticker.dataset.marqueeInit = '1';

        var track   = ticker.querySelector('[data-marquee-track]');
        var reverse = ticker.hasAttribute('data-marquee-reverse');
        if (!track) return;

        track.style.animation = 'none';

        var setWidth     = 0;
        var pos          = 0;
        var velocity     = 0;
        var dragging     = false;
        var dragStartX   = 0;
        var dragStartPos = 0;
        var lastDragX    = 0;
        var lastDragMs   = 0;
        var lastTs       = null;

        var AUTO_PPS = reverse ? 60 : 80;

        function measure() {
            setWidth = track.firstElementChild ? track.firstElementChild.offsetWidth : 0;
        }

        function ensureCoverage() {
            if (!setWidth) return;
            var firstSet = track.firstElementChild;
            if (!firstSet) return;
            var setsNeeded = Math.ceil(window.innerWidth / setWidth) + 2;
            while (track.children.length < setsNeeded) {
                var clone = firstSet.cloneNode(true);
                clone.setAttribute('aria-hidden', 'true');
                clone.querySelectorAll('img').forEach(function (img) { img.alt = ''; });
                track.appendChild(clone);
            }
        }

        function wrap(p) {
            if (!setWidth) return p;
            p = p % setWidth;
            if (p > 0)          p -= setWidth;
            if (p <= -setWidth) p += setWidth;
            return p;
        }

        function applyTransform() {
            track.style.transform = 'translateX(' + pos + 'px)';
        }

        function tick(ts) {
            var dt = 0;
            if (lastTs !== null) dt = Math.min((ts - lastTs) / 1000, 0.05);
            lastTs = ts;

            if (!dragging && dt > 0) {
                if (Math.abs(velocity) > 1) {
                    pos      = wrap(pos + velocity * dt);
                    velocity -= velocity * 5 * dt;
                } else {
                    velocity = 0;
                    pos      = wrap(pos + (reverse ? AUTO_PPS : -AUTO_PPS) * dt);
                }
                applyTransform();
            }

            requestAnimationFrame(tick);
        }

        ticker.addEventListener('mousedown', function (e) {
            dragging            = true;
            dragStartX          = e.clientX;
            dragStartPos        = pos;
            lastDragX           = e.clientX;
            lastDragMs          = performance.now();
            velocity            = 0;
            ticker.style.cursor = 'grabbing';
        });

        window.addEventListener('mousemove', function (e) {
            if (!dragging) return;
            pos = wrap(dragStartPos + (e.clientX - dragStartX));
            applyTransform();
            var now = performance.now();
            var dt  = now - lastDragMs;
            if (dt > 0) velocity = (e.clientX - lastDragX) / dt * 1000;
            lastDragX  = e.clientX;
            lastDragMs = now;
        });

        window.addEventListener('mouseup', function () {
            if (!dragging) return;
            dragging            = false;
            ticker.style.cursor = '';
        });

        ticker.addEventListener('touchstart', function (e) {
            dragging     = true;
            dragStartX   = e.touches[0].clientX;
            dragStartPos = pos;
            lastDragX    = e.touches[0].clientX;
            lastDragMs   = performance.now();
            velocity     = 0;
        }, { passive: true });

        window.addEventListener('touchmove', function (e) {
            if (!dragging) return;
            pos = wrap(dragStartPos + (e.touches[0].clientX - dragStartX));
            applyTransform();
            var now = performance.now();
            var dt  = now - lastDragMs;
            if (dt > 0) velocity = (e.touches[0].clientX - lastDragX) / dt * 1000;
            lastDragX  = e.touches[0].clientX;
            lastDragMs = now;
        }, { passive: true });

        window.addEventListener('touchend', function () {
            dragging = false;
        });

        measure();
        ensureCoverage();
        if (reverse) pos = wrap(-setWidth * 0.4);
        requestAnimationFrame(tick);
    }

    function init() {
        document.querySelectorAll('[data-marquee]').forEach(initTicker);
    }

    if (document.readyState === 'complete') {
        init();
    } else {
        window.addEventListener('load', init);
    }
})();
