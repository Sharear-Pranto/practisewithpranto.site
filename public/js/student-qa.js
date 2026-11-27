/* =====================================================================
   Questions and answers: every question of the chosen course (and chapter) is on one page.
   Here the page is only narrowed down in the browser (type, search), jumped around, and the answers can be
   hidden for self-testing. Equations are drawn only when a question comes near the screen, so a long page
   stays fast.
   ===================================================================== */
(function () {
    'use strict';

    function init() {
        var list = document.getElementById('qa-list');

        if (!list) { return; }

        var cards = [].slice.call(list.querySelectorAll('.qa-card'));
        var groups = [].slice.call(list.querySelectorAll('.qa-group'));
        var sections = [].slice.call(list.querySelectorAll('.qa-section'));
        var chips = [].slice.call(document.querySelectorAll('.qa-chip'));
        var search = document.getElementById('qa-search');
        var jump = document.getElementById('qa-jump');
        var answers = document.getElementById('qa-answers');
        var countEl = document.getElementById('qa-count');
        var emptyEl = document.getElementById('qa-empty');
        var topBtn = document.getElementById('qa-top');
        var form = document.getElementById('qa-filter');

        var type = '';
        var term = '';
        var timer = null;

        /* ---------- equations, only when a question is near the screen ---------- */
        function renderMath(node) {
            if (node.getAttribute('data-math') === '1') { return; }

            node.setAttribute('data-math', '1');

            if (typeof window.renderMathInElement === 'function') {
                window.renderMathInElement(node, {
                    delimiters: [{ left: '$$', right: '$$', display: true }, { left: '$', right: '$', display: false }],
                    throwOnError: false
                });
            }
        }

        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        renderMath(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            }, { rootMargin: '700px 0px' });

            cards.forEach(function (card) { observer.observe(card); });
        } else {
            cards.forEach(renderMath);
        }

        /* ---------- narrowing down ---------- */
        function textOf(card) {
            if (card.__text === undefined) { card.__text = card.textContent.replace(/\s+/g, ' ').toLowerCase(); }

            return card.__text;
        }

        function apply() {
            var shown = 0;

            cards.forEach(function (card) {
                var ok = (type === '' || card.getAttribute('data-type') === type) && (term === '' || textOf(card).indexOf(term) !== -1);

                card.hidden = !ok;

                if (ok) { shown++; }
            });

            groups.forEach(function (group) { group.hidden = !group.querySelector('.qa-card:not([hidden])'); });
            sections.forEach(function (section) { section.hidden = !section.querySelector('.qa-group:not([hidden])'); });

            if (countEl) { countEl.textContent = shown + (shown === 1 ? ' question' : ' questions'); }
            if (emptyEl) { emptyEl.hidden = shown > 0; }

            // the "jump to" list only offers what is still on the page
            if (jump) {
                [].forEach.call(jump.options, function (option) {
                    if (!option.value) { return; }

                    var target = document.getElementById(option.value);

                    option.hidden = !target || target.hidden;
                    option.disabled = option.hidden;
                });
            }
        }

        chips.forEach(function (chip) {
            chip.addEventListener('click', function () {
                type = chip.getAttribute('data-type') || '';

                chips.forEach(function (c) { c.setAttribute('aria-pressed', c === chip ? 'true' : 'false'); });
                apply();
            });
        });

        if (search) {
            search.addEventListener('input', function () {
                clearTimeout(timer);
                timer = setTimeout(function () {
                    term = search.value.replace(/\s+/g, ' ').trim().toLowerCase();
                    apply();
                }, 180);
            });
        }

        /* ---------- jumping to a chapter ---------- */
        if (jump) {
            jump.addEventListener('change', function () {
                var target = jump.value ? document.getElementById(jump.value) : null;

                if (target) { target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }

                jump.selectedIndex = 0;
            });
        }

        /* ---------- answers on or off ---------- */
        function showAnswers(on) {
            list.classList.toggle('qa-hide', !on);

            cards.forEach(function (card) {
                card.classList.remove('is-revealed');

                var button = card.querySelector('.qa-reveal');

                if (button) { button.textContent = 'Show answer'; }
            });
        }

        if (answers) {
            var saved = null;

            try { saved = localStorage.getItem('qa_show_answers'); } catch (e) { /* storage may be off */ }

            if (saved === '0') { answers.checked = false; }

            showAnswers(answers.checked);

            answers.addEventListener('change', function () {
                showAnswers(answers.checked);

                try { localStorage.setItem('qa_show_answers', answers.checked ? '1' : '0'); } catch (e) { /* ignore */ }
            });
        }

        list.addEventListener('click', function (e) {
            var button = e.target.closest('.qa-reveal');

            if (!button) { return; }

            var card = button.closest('.qa-card');
            var open = card.classList.toggle('is-revealed');

            button.textContent = open ? 'Hide answer' : 'Show answer';
        });

        /* ---------- back to the top ---------- */
        if (topBtn) {
            window.addEventListener('scroll', function () {
                topBtn.classList.toggle('show', window.pageYOffset > 700);
            }, { passive: true });

            topBtn.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
        }

        /* ---------- course and chapter choice: the page is loaded again with the new choice ---------- */
        if (form) {
            var course = document.getElementById('qa-course');
            var chapter = document.getElementById('qa-chapter');

            function submit() {
                list.classList.add('qa-loading');
                form.submit();
            }

            if (course) {
                course.addEventListener('change', function () {
                    if (chapter) { chapter.value = ''; }

                    submit();
                });
            }

            if (chapter) { chapter.addEventListener('change', submit); }

            window.addEventListener('pageshow', function (e) {
                if (e.persisted) { list.classList.remove('qa-loading'); }
            });
        }

        apply();
    }

    if (document.readyState !== 'loading') { init(); } else { document.addEventListener('DOMContentLoaded', init); }
})();