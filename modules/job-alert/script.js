(function () {
    'use strict';

    function init() {
        document.querySelectorAll('[data-ja2-form]').forEach(function (form) {
            var btn     = form.querySelector('[data-ja2-submit]');
            var labelEl = form.querySelector('[data-ja2-label]');

            // Store original label so we can restore it after an error
            if (labelEl) labelEl.dataset.original = labelEl.textContent;

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                handleSubmit(form, btn, labelEl);
            });
        });
    }

    /*
     * The form is handled server-side by the Job Alerts plugin (POST on init):
     *   success → 302 redirect back with ?job-alert-created=true
     *   errors  → stored in a transient, 302 back; the template renders them
     *             into [data-ja2-error] on that follow-up GET.
     * We submit via fetch (which follows the redirect) so the page never
     * reloads, then read the outcome from the final URL / redirected HTML.
     */
    function handleSubmit(form, btn, labelEl) {
        var errorEl   = form.querySelector('[data-ja2-error]');
        var successEl = form.closest('.ja2-content')
                            ? form.closest('.ja2-content').querySelector('[data-ja2-success]')
                            : null;

        // Clear previous error
        if (errorEl) { errorEl.hidden = true; errorEl.textContent = ''; }

        // Client-side validation
        var name  = form.elements['job-alert-name'].value.trim();
        var email = form.elements['job-alert-email'].value.trim();

        if (!name || !email) {
            showError(errorEl, 'Vul alle verplichte velden in.');
            return;
        }

        // Loading state
        setLoading(btn, labelEl, true);

        fetch(form.action, {
            method: 'POST',
            body:   new FormData(form),
        })
        .then(function (res) {
            return res.text().then(function (html) { return { res: res, html: html }; });
        })
        .then(function (r) {
            if (r.res.url.indexOf('job-alert-created=true') !== -1) {
                form.hidden = true;
                if (successEl) successEl.hidden = false;
                return;
            }
            // Redirected back with validation errors rendered server-side —
            // lift the message out of the returned page.
            var doc = new DOMParser().parseFromString(r.html, 'text/html');
            var err = doc.querySelector('[data-ja2-error]:not([hidden])');
            var msg = err ? err.textContent.trim() : '';
            showError(errorEl, msg || 'Er is iets misgegaan. Probeer opnieuw.');
            setLoading(btn, labelEl, false);
        })
        .catch(function () {
            showError(errorEl, 'Geen verbinding. Probeer opnieuw.');
            setLoading(btn, labelEl, false);
        });
    }

    function showError(el, msg) {
        if (!el) return;
        el.textContent = msg;
        el.hidden = false;
    }

    function setLoading(btn, labelEl, loading) {
        if (!btn) return;
        btn.disabled = loading;
        if (labelEl) {
            labelEl.textContent = loading
                ? 'Bezig…'
                : (labelEl.dataset.original || 'Aanmelden voor jobalerts');
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
