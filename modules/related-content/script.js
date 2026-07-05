(function () {
    function init() {
        document.querySelectorAll('[data-related-content-block]').forEach(function (block) {
            var btn   = block.querySelector('[data-rc-toggle]');
            var cards = Array.from(block.querySelectorAll('[data-rc-card]'));
            if (!btn || cards.length <= 3) return;

            var expanded = false;

            btn.addEventListener('click', function () {
                expanded = !expanded;
                cards.slice(3).forEach(function (card) {
                    card.hidden = !expanded;
                });
                btn.textContent = expanded ? 'Toon minder' : 'Laad meer';
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
