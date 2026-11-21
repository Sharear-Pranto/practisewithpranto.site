(function () {
    'use strict';

    var doc = document;
    var win = window;

    function ready(fn) {
        if (doc.readyState !== 'loading') { fn(); } else { doc.addEventListener('DOMContentLoaded', fn); }
    }

    ready(function () {
        var topbar = doc.querySelector('.topbar');
        var navToggle = doc.querySelector('.nav-toggle');

        /* ---------- top bar: shadow while scrolling, close the phone menu ---------- */
        function closeNav() {
            if (topbar && topbar.classList.contains('open')) {
                topbar.classList.remove('open');
                if (navToggle) { navToggle.setAttribute('aria-expanded', 'false'); }
            }
        }

        doc.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeNav(); } });
        doc.addEventListener('click', function (e) {
            if (topbar && e.target.closest && !e.target.closest('.topbar')) { closeNav(); }
        });

        /* ---------- back to top button ---------- */
        var toTop = doc.createElement('button');
        toTop.type = 'button';
        toTop.className = 'to-top';
        toTop.setAttribute('aria-label', 'Back to top');
        toTop.innerHTML = '<svg class="ic"><use href="#i-chevron-up"/></svg>';
        doc.body.appendChild(toTop);
        toTop.addEventListener('click', function () { win.scrollTo({ top: 0, behavior: 'smooth' }); });

        function onScroll() {
            var y = win.pageYOffset || doc.documentElement.scrollTop;
            if (topbar) { topbar.classList.toggle('scrolled', y > 6); }
            toTop.classList.toggle('show', y > 480);
        }

        win.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        /* ---------- loading bar ---------- */
        var bar = doc.createElement('div');
        bar.id = 'nprogress';
        doc.body.appendChild(bar);
        var timer = null;

        function startProgress() {
            var width = 8;
            clearInterval(timer);
            bar.style.width = width + '%';
            bar.classList.add('on');
            timer = setInterval(function () {
                width += (90 - width) * 0.08;
                bar.style.width = width + '%';
            }, 200);
        }

        function resetProgress() {
            clearInterval(timer);
            bar.classList.remove('on');
            bar.style.width = '0';
        }

        win.addEventListener('pageshow', function () {
            resetProgress();
            doc.querySelectorAll('.is-loading').forEach(function (b) {
                b.classList.remove('is-loading');
                b.disabled = false;
            });
        });

        /* ---------- toasts ---------- */
        var toasts = doc.createElement('div');
        toasts.className = 'toasts';
        toasts.setAttribute('aria-live', 'polite');
        doc.body.appendChild(toasts);

        win.appToast = function (message, ms) {
            var el = doc.createElement('div');
            el.className = 'toast';
            el.innerHTML = '<svg class="ic"><use href="#i-download"/></svg><span></span>';
            el.querySelector('span').textContent = message;
            toasts.appendChild(el);

            setTimeout(function () {
                el.classList.add('out');
                setTimeout(function () { if (el.parentNode) { el.parentNode.removeChild(el); } }, 320);
            }, ms || 4500);
        };

        /* ---------- links: progress bar, file download notice ---------- */
        doc.addEventListener('click', function (e) {
            var a = e.target.closest ? e.target.closest('a[href]') : null;

            if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) { return; }

            var href = a.getAttribute('href');

            if (!href || href.charAt(0) === '#' || a.hasAttribute('download') || a.origin !== win.location.origin) { return; }

            if (/\/(?:pdf|docx)$/.test(a.pathname)) {
                win.appToast('Preparing your file. The first time can take a few seconds.');
                return;
            }

            if (a.target === '_blank') { return; }

            startProgress();
        });

        /* ---------- forms: progress bar, busy button ---------- */
        doc.addEventListener('submit', function (e) {
            var form = e.target;

            if (!(form instanceof win.HTMLFormElement) || e.defaultPrevented) { return; }

            var button = form.querySelector('button[type="submit"], button:not([type])');

            startProgress();

            if (button) {
                win.requestAnimationFrame(function () {
                    button.classList.add('is-loading');
                    button.disabled = true;
                });
            }
        });

        /* ---------- success messages fade away ---------- */
        doc.querySelectorAll('.alert-ok').forEach(function (el) {
            setTimeout(function () {
                el.classList.add('leaving');
                setTimeout(function () { if (el.parentNode) { el.parentNode.removeChild(el); } }, 420);
            }, 7000);
        });

        /* ---------- cards fade in while scrolling ---------- */
        var targets = doc.querySelectorAll('main .card');

        if ('IntersectionObserver' in win && targets.length) {
            var observer = new win.IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('in');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.06 });

            targets.forEach(function (el, i) {
                el.classList.add('reveal');
                el.style.setProperty('--d', Math.min(i, 5) * 55 + 'ms');
                observer.observe(el);
            });

            // safety net: never leave anything hidden
            setTimeout(function () {
                targets.forEach(function (el) { el.classList.add('in'); });
            }, 2500);
        }
    });
})();

/* ---------- show / hide password (every password field) ---------- */
(function () {
    'use strict';

    var EYE = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
    var EYE_OFF = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

    function enhance(input) {
        if (input.getAttribute('data-pw-ready')) { return; }

        input.setAttribute('data-pw-ready', '1');

        var wrap = document.createElement('div');
        var button = document.createElement('button');

        wrap.className = 'pw-wrap';
        input.parentNode.insertBefore(wrap, input);
        wrap.appendChild(input);

        button.type = 'button';
        button.className = 'pw-toggle';
        button.setAttribute('aria-label', 'Show password');
        button.setAttribute('aria-pressed', 'false');
        button.innerHTML = EYE;

        button.addEventListener('click', function () {
            var show = input.type === 'password';

            input.type = show ? 'text' : 'password';
            button.innerHTML = show ? EYE_OFF : EYE;
            button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            button.setAttribute('aria-pressed', show ? 'true' : 'false');
        });

        wrap.appendChild(button);
    }

    function init() {
        document.querySelectorAll('input[type="password"]').forEach(enhance);
    }

    if (document.readyState !== 'loading') { init(); } else { document.addEventListener('DOMContentLoaded', init); }
})();