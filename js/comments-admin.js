/* =====================================================================
   The admin comment pages: equations are drawn in every text on the page, and the list and the open
   conversation keep themselves up to date (a new message appears by itself). Without scripts the pages
   work as before.
   ===================================================================== */
(function () {
    'use strict';

    var LIST_MS = 8000;
    var THREAD_MS = 5000;

    var DELIMITERS = [
        { left: '$$', right: '$$', display: true },
        { left: '\\[', right: '\\]', display: true },
        { left: '\\(', right: '\\)', display: false },
        { left: '$', right: '$', display: false }
    ];

    function math(node) {
        if (node && typeof window.renderMathInElement === 'function') {
            window.renderMathInElement(node, { delimiters: DELIMITERS, throwOnError: false });
        }
    }

    // data from the server; a page (the sign-in page after the session ended) or an error is not data
    function request(url) {
        return fetch(url, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        }).then(function (res) {
            if (res.redirected || !/json/.test(res.headers.get('content-type') || '')) { throw new Error('session'); }
            if (!res.ok) { throw new Error('http ' + res.status); }

            return res.json();
        });
    }

    // asks again and again; stops for good when the session has ended
    function every(ms, task) {
        var stopped = false;
        var busy = false;

        function run() {
            if (stopped || busy || document.hidden) { return; }

            busy = true;

            task().then(function () { busy = false; }, function (e) {
                busy = false;

                if (e && e.message === 'session') { stopped = true; }
            });
        }

        setInterval(run, ms);
        document.addEventListener('visibilitychange', function () { if (!document.hidden) { run(); } });
        window.addEventListener('focus', run);
    }

    function liveList(body) {
        var feed = body.getAttribute('data-feed');
        var rev = body.getAttribute('data-rev') || '';

        every(LIST_MS, function () {
            var sep = window.location.search ? window.location.search + '&' : '?';

            return request(feed + sep + 'rev=' + encodeURIComponent(rev)).then(function (d) {
                if (d.unchanged) { return; }

                var before = {};

                [].forEach.call(body.querySelectorAll('tr[data-id]'), function (row) { before[row.getAttribute('data-id')] = true; });

                rev = String(d.rev);
                body.innerHTML = d.rows;

                [].forEach.call(body.querySelectorAll('tr[data-id]'), function (row) {
                    if (!before[row.getAttribute('data-id')]) { row.classList.add('row-new'); }
                });

                [].forEach.call(document.querySelectorAll('[data-count]'), function (button) {
                    var n = d.counts[button.getAttribute('data-count')];

                    if (n !== undefined) { button.textContent = button.getAttribute('data-label') + ' (' + n + ')'; }
                });

                math(body);
            });
        });
    }

    function liveThread(box) {
        var feed = box.getAttribute('data-feed');
        var rev = box.getAttribute('data-rev') || '';
        var hidden = box.getAttribute('data-hidden') === '1';
        var status = document.getElementById('cm-status');

        every(THREAD_MS, function () {
            return request(feed + '?rev=' + encodeURIComponent(rev)).then(function (d) {
                if (d.unchanged) { return; }

                // hidden or shown by someone else: the reply box has to change, so the page is loaded again
                if (!!d.hidden !== hidden) { window.location.reload(); return; }

                var gap = document.documentElement.scrollHeight - window.pageYOffset - window.innerHeight;
                var count = box.querySelectorAll('.cm-msg').length;

                rev = String(d.rev);
                box.innerHTML = d.thread;

                if (status) { status.innerHTML = d.status; }

                [].forEach.call(box.querySelectorAll('.cm-msg'), function (msg, i) {
                    if (i >= count) { msg.classList.add('is-new'); }
                });

                math(box);

                // someone reading the end of the conversation stays at the end
                if (gap < 120) { window.scrollTo({ top: document.documentElement.scrollHeight, behavior: 'smooth' }); }
            });
        });
    }

    function init() {
        math(document.querySelector('main') || document.body);

        var rows = document.getElementById('cm-rows');
        var thread = document.getElementById('cm-thread');

        if (rows && rows.getAttribute('data-feed')) { liveList(rows); }
        if (thread && thread.getAttribute('data-feed')) { liveThread(thread); }
    }

    if (document.readyState !== 'loading') { init(); } else { document.addEventListener('DOMContentLoaded', init); }
})();