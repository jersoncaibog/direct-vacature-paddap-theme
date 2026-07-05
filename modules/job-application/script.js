(function () {
    function init() {
        document.querySelectorAll('.accordion:not([data-accordion-ready])').forEach(function (accordion) {
            accordion.setAttribute('data-accordion-ready', '');
            var items = accordion.querySelectorAll('[data-accordion-item]');

            items.forEach(function (item) {
                var trigger = item.querySelector('[data-accordion-trigger]');
                var panel   = item.querySelector('[data-accordion-panel]');
                if (!trigger || !panel) return;

                trigger.addEventListener('click', function () {
                    var isOpen = trigger.getAttribute('aria-expanded') === 'true';

                    items.forEach(function (sibling) {
                        var t = sibling.querySelector('[data-accordion-trigger]');
                        var p = sibling.querySelector('[data-accordion-panel]');
                        var a = sibling.querySelector('[data-accordion-arrow]');
                        if (t) t.setAttribute('aria-expanded', 'false');
                        if (p) p.style.gridTemplateRows = '0fr';
                        if (a) a.style.transform = '';
                    });

                    if (!isOpen) {
                        trigger.setAttribute('aria-expanded', 'true');
                        panel.style.gridTemplateRows = '1fr';
                        var arrow = item.querySelector('[data-accordion-arrow]');
                        if (arrow) arrow.style.transform = 'rotate(180deg)';
                    }
                });
            });
        });

        document.querySelectorAll('[data-file-input]').forEach(function (input) {
            var label = input.closest('label').querySelector('[data-file-label]');
            if (!label) return;
            input.addEventListener('change', function () {
                label.textContent = input.files.length ? input.files[0].name : 'Upload je cv hier';
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
