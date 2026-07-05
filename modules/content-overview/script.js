(function () {

    var PAGE = 9; // cards revealed per "Laad meer" click

    function initBlock(block) {
        var grid     = block.querySelector('[data-co-grid]');
        var select   = block.querySelector('[data-co-filter]');
        var search   = block.querySelector('[data-co-search]');
        var resetBtn = block.querySelector('[data-co-reset]');
        var moreBtn  = block.querySelector('[data-co-more]');
        var moreWrap = block.querySelector('[data-co-more-wrap]');
        var lessBtn  = block.querySelector('[data-co-less]');
        var lessWrap = block.querySelector('[data-co-less-wrap]');
        var emptyEl  = block.querySelector('[data-co-empty]');
        if (!grid) return;

        var cards = Array.prototype.slice.call(grid.querySelectorAll('[data-co-card]'));
        var visible = PAGE;

        function apply() {
            var cat = select ? select.value.toLowerCase() : '';
            var kw  = search ? search.value.toLowerCase().trim() : '';

            // Cards matching the current filters
            var matched = cards.filter(function (card) {
                var okCat = !cat || card.getAttribute('data-category') === cat;
                var okKw  = !kw || (card.getAttribute('data-search') || '').indexOf(kw) !== -1;
                return okCat && okKw;
            });

            // Hide all, then reveal the first `visible` matches
            cards.forEach(function (c) { c.hidden = true; });
            matched.slice(0, visible).forEach(function (c) { c.hidden = false; });

            var shown = Math.min(visible, matched.length);
            if (emptyEl) emptyEl.hidden = matched.length !== 0;
            if (moreWrap) moreWrap.hidden = matched.length <= visible;
            if (lessWrap) lessWrap.hidden = shown <= PAGE;
        }

        if (select) select.addEventListener('change', function () { visible = PAGE; apply(); });
        if (search) search.addEventListener('input',  function () { visible = PAGE; apply(); });

        if (resetBtn) resetBtn.addEventListener('click', function () {
            if (select) select.value = '';
            if (search) search.value = '';
            visible = PAGE;
            apply();
        });

        if (moreBtn) moreBtn.addEventListener('click', function () {
            visible += PAGE;
            apply();
        });

        if (lessBtn) lessBtn.addEventListener('click', function () {
            visible = PAGE;
            apply();
        });

        apply();
    }

    function init() {
        document.querySelectorAll('[data-content-overview]').forEach(initBlock);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
