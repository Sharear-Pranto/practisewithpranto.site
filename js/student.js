/* =====================================================================
   Student interface helpers (shared by every student page and the exam screen)
   window.SX.toast(message, type)         small message at the bottom of the screen
   window.SX.fetchJson(url, options)      JSON request with timeouts, retries and friendly errors
   window.SX.busy(button, work)           disables a button while an action runs (no double clicks)
   [data-copy]                            click to copy (the Student ID uses it)
   ===================================================================== */
(function () {
    'use strict';

    var win = window;
    var doc = document;
    var SX = win.SX = win.SX || {};
    var meta = doc.querySelector('meta[name="csrf-token"]');
    var csrf = meta ? meta.getAttribute('content') : '';

    function ready(fn) {
        if (doc.readyState !== 'loading') { fn(); } else { doc.addEventListener('DOMContentLoaded', fn); }
    }

    function delay(ms) {
        return new Promise(function (resolve) { setTimeout(resolve, ms); });
    }

    /* ---------- messages ---------- */
    var toastBox = null;

    SX.toast = function (message, type, ms) {
        if (!doc.body) { return; }

        if (!toastBox) {
            toastBox = doc.createElement('div');
            toastBox.className = 'sx-toasts';
            toastBox.setAttribute('aria-live', 'polite');
            doc.body.appendChild(toastBox);
        }

        var el = doc.createElement('div');
        el.className = 'sx-toast sx-toast-' + (type || 'info');
        el.setAttribute('role', type === 'error' ? 'alert' : 'status');
        el.textContent = message;
        toastBox.appendChild(el);

        function close() {
            el.classList.add('out');
            setTimeout(function () { if (el.parentNode) { el.parentNode.removeChild(el); } }, 260);
        }

        el.addEventListener('click', close);
        setTimeout(close, ms || (type === 'error' ? 6500 : 3200));
    };

    /* ---------- banner (offline, expired page) ---------- */
    var banner = null;
    var bannerKind = '';

    function showBanner(kind, text, actionLabel, action) {
        if (!doc.body) { return; }

        if (!banner) {
            banner = doc.createElement('div');
            banner.className = 'sx-banner';
            banner.setAttribute('role', 'status');
            doc.body.appendChild(banner);
        }

        bannerKind = kind;
        banner.className = 'sx-banner sx-banner-' + kind;
        banner.innerHTML = '';

        var span = doc.createElement('span');
        span.textContent = text;
        banner.appendChild(span);

        if (actionLabel) {
            var button = doc.createElement('button');
            button.type = 'button';
            button.textContent = actionLabel;
            button.addEventListener('click', action);
            banner.appendChild(button);
        }

        banner.hidden = false;
    }

    function hideBanner(kind) {
        if (banner && bannerKind === kind) { banner.hidden = true; bannerKind = ''; }
    }

    SX.setOffline = function (offline) {
        if (offline) {
            showBanner('offline', 'No internet connection. What you have done is kept, and it will be sent when you are back online.');
        } else {
            hideBanner('offline');
        }
    };

    win.addEventListener('offline', function () { SX.setOffline(true); });
    win.addEventListener('online', function () { SX.setOffline(false); });

    ready(function () { if (navigator.onLine === false) { SX.setOffline(true); } });

    /* ---------- a signed-out or expired session, from any request ---------- */
    function sessionProblem(status, body) {
        if (status === 401) {
            win.location.href = (body && body.redirect) || '/student/login';
            return;
        }

        if (status === 419) {
            showBanner('expired', 'This page expired for your security. Reload it to continue.', 'Reload', function () { win.location.reload(); });
        }
    }

    // every fetch on student pages (including the exam screen's own) is watched for these two cases
    if (win.fetch) {
        var nativeFetch = win.fetch.bind(win);

        win.fetch = function () {
            return nativeFetch.apply(null, arguments).then(function (res) {
                if (res.status === 401 || res.status === 419) {
                    res.clone().json().catch(function () { return null; }).then(function (body) { sessionProblem(res.status, body); });
                }

                return res;
            });
        };
    }

    /* ---------- friendly errors ---------- */
    SX.makeError = function (status, data) {
        var message;

        if (status === 422 && data && data.errors) {
            var first = Object.keys(data.errors)[0];
            message = data.errors[first][0];
        } else if (status === 403) {
            message = (data && data.message) || 'You are not allowed to do that.';
        } else if (status === 404) {
            message = 'That could not be found. It may have been removed.';
        } else if (status === 419) {
            message = 'This page expired. Please reload it.';
        } else if (status === 429) {
            message = 'You are doing that too quickly. Please wait a moment and try again.';
        } else if (status >= 500) {
            message = 'Something went wrong on our side. Please try again.';
        } else {
            message = (data && data.message) || 'That did not work. Please try again.';
        }

        var error = new Error(message);
        error.status = status;
        error.data = data;
        error.userMessage = message;

        return error;
    };

    /* ---------- requests ----------
       GET requests, and POSTs that carry an idempotencyKey, are retried after a short wait when the network
       fails or the server is briefly unavailable. The key lets the server ignore a repeat of the same action. */
    SX.fetchJson = function (url, options) {
        options = options || {};

        var method = (options.method || 'GET').toUpperCase();
        var retries = options.retries != null ? options.retries : ((method === 'GET' || options.idempotencyKey) ? 3 : 0);
        var headers = { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf };
        var body;

        if (options.body !== undefined) {
            headers['Content-Type'] = 'application/json';
            body = JSON.stringify(options.body);
        }

        if (options.idempotencyKey) { headers['X-Idempotency-Key'] = options.idempotencyKey; }

        function attempt(n) {
            var controller = 'AbortController' in win ? new win.AbortController() : null;
            var timer = controller ? setTimeout(function () { controller.abort(); }, options.timeout || 20000) : null;

            return fetch(url, {
                method: method,
                headers: headers,
                body: body,
                credentials: 'same-origin',
                signal: controller ? controller.signal : undefined
            }).then(function (res) {
                clearTimeout(timer);

                return res.json().catch(function () { return {}; }).then(function (data) {
                    if (res.ok) {
                        SX.setOffline(false);

                        return data;
                    }

                    if (res.status >= 502 && res.status <= 504 && n < retries) {
                        return delay(600 * Math.pow(2, n)).then(function () { return attempt(n + 1); });
                    }

                    throw SX.makeError(res.status, data);
                });
            }, function () {
                clearTimeout(timer);

                if (n < retries) {
                    return delay(600 * Math.pow(2, n)).then(function () { return attempt(n + 1); });
                }

                SX.setOffline(navigator.onLine === false);

                var error = new Error('No connection. Please check your internet and try again.');
                error.network = true;
                error.userMessage = error.message;

                throw error;
            });
        }

        return attempt(0);
    };

    SX.uuid = function () {
        if (win.crypto && win.crypto.randomUUID) { return win.crypto.randomUUID(); }

        return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function (c) {
            var r = Math.random() * 16 | 0;

            return (c === 'x' ? r : (r & 3 | 8)).toString(16);
        });
    };

    // runs work() (it returns a promise) while the button is disabled, so a double click does nothing
    SX.busy = function (button, work) {
        if (button.getAttribute('data-sx-busy')) { return Promise.resolve(); }

        button.setAttribute('data-sx-busy', '1');
        button.classList.add('sx-busy');
        button.disabled = true;

        function done() {
            button.removeAttribute('data-sx-busy');
            button.classList.remove('sx-busy');
            button.disabled = false;
        }

        return Promise.resolve().then(work).then(function (value) { done(); return value; }, function (error) { done(); throw error; });
    };

    /* ---------- copy to the clipboard ---------- */
    var allowCopy = false;

    function copyText(text) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            return navigator.clipboard.writeText(text);
        }

        return new Promise(function (resolve, reject) {
            var area = doc.createElement('textarea');

            area.value = text;
            area.setAttribute('readonly', '');
            area.style.cssText = 'position:fixed;top:0;left:0;opacity:0;';
            doc.body.appendChild(area);
            area.select();
            allowCopy = true;

            try {
                if (doc.execCommand('copy')) { resolve(); } else { reject(new Error('copy failed')); }
            } catch (e) {
                reject(e);
            }

            allowCopy = false;
            doc.body.removeChild(area);
        });
    }

    SX.copy = copyText;

    function copyFrom(el) {
        var text = el.getAttribute('data-copy') || el.textContent.trim();
        var label = el.getAttribute('data-copy-label') || 'Copied';

        copyText(text).then(function () {
            el.classList.add('copied');
            setTimeout(function () { el.classList.remove('copied'); }, 1400);
            SX.toast(label + ': ' + text, 'success', 2200);
        }, function () {
            SX.toast('Could not copy automatically. Please note it down: ' + text, 'error');
        });
    }

    doc.addEventListener('click', function (e) {
        var el = e.target.closest ? e.target.closest('[data-copy]') : null;

        if (el) { e.preventDefault(); copyFrom(el); }
    });

    doc.addEventListener('keydown', function (e) {
        if (e.key !== 'Enter' && e.key !== ' ') { return; }

        var el = e.target.closest ? e.target.closest('[data-copy]') : null;

        if (el) { e.preventDefault(); copyFrom(el); }
    });

    /* ---------- question content cannot be copied; inputs and text boxes keep working ---------- */
    function editable(el) {
        return !!(el && el.closest && el.closest('input, textarea, select, [contenteditable=""], [contenteditable="true"]'));
    }

    function copyable(el) {
        return !!(el && el.closest && el.closest('[data-copy]'));
    }

    function guarded() {
        return !!(doc.body && doc.body.classList.contains('sx-protect'));
    }

    ['copy', 'cut'].forEach(function (type) {
        doc.addEventListener(type, function (e) {
            if (allowCopy || !guarded() || editable(e.target) || editable(doc.activeElement) || copyable(e.target)) { return; }

            e.preventDefault();

            if (e.clipboardData) { e.clipboardData.setData('text/plain', ''); }
        });
    });

    ['contextmenu', 'dragstart', 'selectstart'].forEach(function (type) {
        doc.addEventListener(type, function (e) {
            if (!guarded() || editable(e.target) || copyable(e.target)) { return; }

            e.preventDefault();
        });
    });

    /* ---------- one device at a time: the server is asked every few seconds whether this session is still the one ---------- */
    ready(function () {
        var url = doc.body ? doc.body.getAttribute('data-sx-ping') : '';

        if (!url) { return; }

        var running = false;

        function ping() {
            if (running || doc.hidden) { return; }

            running = true;

            // the fetch wrapper above moves the page to the sign-in screen when the answer is 401
            fetch(url, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            }).catch(function () { /* offline: nothing to do */ }).then(function () { running = false; });
        }

        setInterval(ping, 15000);
        doc.addEventListener('visibilitychange', function () { if (!doc.hidden) { ping(); } });
        win.addEventListener('focus', ping);
    });

    /* ---------- live countdowns: <span data-countdown data-remaining="seconds" data-suffix=" left" data-reload="1"> ----------
       The time left is sent by the server and counted down here, so the clock of the device does not matter. */
    ready(function () {
        var items = [].slice.call(doc.querySelectorAll('[data-countdown]'));

        if (!items.length) { return; }

        var started = win.performance.now();

        function two(n) { return n < 10 ? '0' + n : String(n); }
        function plural(n, word) { return n + ' ' + word + (n === 1 ? '' : 's'); }

        function format(total) {
            var d = Math.floor(total / 86400);
            var h = Math.floor((total % 86400) / 3600);
            var m = Math.floor((total % 3600) / 60);
            var s = total % 60;

            if (d > 0) { return plural(d, 'day') + ' ' + plural(h, 'hour') + ' ' + m + ' min'; }
            if (h > 0) { return plural(h, 'hour') + ' ' + m + ' min ' + two(s) + ' s'; }
            if (m > 0) { return m + ' min ' + two(s) + ' s'; }

            return s + ' s';
        }

        function tick() {
            var elapsed = Math.floor((win.performance.now() - started) / 1000);

            items.forEach(function (el) {
                var left = Math.max(0, parseInt(el.getAttribute('data-remaining'), 10) - elapsed);

                el.textContent = left > 0 ? format(left) + (el.getAttribute('data-suffix') || '') : (el.getAttribute('data-done-text') || 'now');
                el.classList.toggle('soon', left > 0 && left < 3 * 86400);

                // at zero the page is reloaded; the server decides what the student may see
                if (left === 0 && el.getAttribute('data-reload') && !el.getAttribute('data-done')) {
                    el.setAttribute('data-done', '1');
                    setTimeout(function () { win.location.reload(); }, 1200);
                }
            });
        }

        tick();
        setInterval(tick, 1000);
        doc.addEventListener('visibilitychange', function () { if (!doc.hidden) { tick(); } });
    });

    /* ---------- equations: $...$, $$...$$, \(...\) and \[...\] ----------
       The KaTeX files are loaded the first time an equation has to be drawn on a page that does not have them. */
    var mathPromise = null;

    function mathBase() {
        var tag = doc.querySelector('script[src*="js/student.js"]');

        return tag ? tag.src.replace(/js\/student\.js.*$/, 'vendor/katex/') : '/vendor/katex/';
    }

    function loadScript(src) {
        return new Promise(function (resolve, reject) {
            var tag = doc.createElement('script');

            tag.src = src;
            tag.onload = resolve;
            tag.onerror = function () { reject(new Error('math')); };
            doc.head.appendChild(tag);
        });
    }

    function ensureMath() {
        if (typeof win.renderMathInElement === 'function') { return Promise.resolve(); }

        if (mathPromise) { return mathPromise; }

        var base = mathBase();

        if (!doc.querySelector('link[href*="katex.min.css"]')) {
            var link = doc.createElement('link');

            link.rel = 'stylesheet';
            link.href = base + 'katex.min.css';
            doc.head.appendChild(link);
        }

        mathPromise = (typeof win.katex === 'object' ? Promise.resolve() : loadScript(base + 'katex.min.js'))
            .then(function () { return loadScript(base + 'contrib/auto-render.min.js'); })
            .catch(function (e) { mathPromise = null; throw e; });

        return mathPromise;
    }

    // Draws the equations inside node. The text of the node must be set with textContent first (never as HTML).
    SX.math = function (node) {
        if (!node) { return Promise.resolve(); }

        return ensureMath().then(function () {
            win.renderMathInElement(node, {
                delimiters: [
                    { left: '$$', right: '$$', display: true },
                    { left: '\\[', right: '\\]', display: true },
                    { left: '\\(', right: '\\)', display: false },
                    { left: '$', right: '$', display: false }
                ],
                throwOnError: false
            });
        }, function () { /* the text simply stays as it was typed */ });
    };
})();