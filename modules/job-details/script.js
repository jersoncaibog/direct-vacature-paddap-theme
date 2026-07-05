(function () {
    'use strict';

    var KEY      = 'recent_jobs';
    var MAX_JOBS = 10;

    function writeRecentJob() {
        var section = document.querySelector('.job-details[data-job]');
        if (!section) return;

        var job;
        try {
            job = JSON.parse(section.getAttribute('data-job'));
        } catch (e) { return; }

        if (!job || !job.id) return;

        var stored = [];
        try {
            stored = JSON.parse(localStorage.getItem(KEY) || '[]');
        } catch (e) {}

        // Remove any existing entry for this job (re-inserts at top).
        stored = stored.filter(function (j) { return j.id !== job.id; });
        stored.unshift(job);

        // Cap the list.
        if (stored.length > MAX_JOBS) stored = stored.slice(0, MAX_JOBS);

        try {
            localStorage.setItem(KEY, JSON.stringify(stored));
        } catch (e) {}
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', writeRecentJob);
    } else {
        writeRecentJob();
    }
})();
