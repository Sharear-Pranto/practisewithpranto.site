@php
    $exporting = $embedImages ?? false;
    $orientation = $orientation ?? (request('orientation') === 'landscape' ? 'landscape' : 'portrait');
    $answersOn = $answersOn ?? request()->boolean('answers');
    $cols = (int) ($cols ?? (request('cols') === '1' ? 1 : 2));
    $rule = (bool) ($rule ?? request()->boolean('rule', true));
    [$bn, $en] = \App\Support\PaperFonts::resolve($bn ?? request('bn'), $en ?? request('en'));
    $hasAnswers = in_array($paper->type, ['mcq', 'sq'], true);
    $items = $items ?? \App\Support\PaperLayout::build($paper->questions);
    $stack = \App\Support\PaperFonts::stack($bn, $en);
    $bnFamily = \App\Support\PaperFonts::family('bangla', $bn);
    $lay = ($orientation === 'landscape' ? 'l' : 'p') . $cols;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @unless ($exporting)
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ file_exists(public_path('css/app.css')) ? filemtime(public_path('css/app.css')) : 0 }}">
        <script>document.documentElement.className += ' js';</script>
        <script defer src="{{ asset('js/app.js') }}?v={{ file_exists(public_path('js/app.js')) ? filemtime(public_path('js/app.js')) : 0 }}"></script>
    @endunless
    <title>{{ $paper->title }}</title>
    <style id="page-style">@page { size: A4 {{ $orientation }}; margin: 10mm; }</style>
    <style>{!! \App\Support\PaperFonts::fontFaces($exporting ? ['bangla:' . $bn, 'english:' . $en] : null, $exporting) !!}</style>
    <style>
        body { margin: 0; }

        .sheet { --bn-font: "{{ $bnFamily }}"; font-family: {!! $stack !!}; background: #fff; margin: 0 auto 30px; padding: 10mm; box-sizing: border-box; border: 1px solid #cfcfcf; max-width: 100%; }
        .sheet.orient-portrait { width: 210mm; }
        .sheet.orient-landscape { width: 297mm; }
        .sheet .katex { font-family: KaTeX_Main, var(--bn-font), "Nirmala UI", "Times New Roman", serif; }

        .paper-header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 6px; margin-bottom: 10px; }
        .ph-title { font-size: 20px; font-weight: bold; }
        .ph-sub { font-size: 16px; }
        .ph-meta { display: flex; justify-content: space-between; font-size: 14px; margin-top: 4px; }

        .paper-columns { column-count: 2; column-gap: 10mm; column-rule: 1px solid #999; }
        .cols-1 .paper-columns { column-count: 1; }
        .no-rule .paper-columns { column-rule: none; }
        .sheet.orient-portrait .paper-columns { font-size: 14.5px; }

        .q { display: flex; gap: 6px; margin-bottom: 14px; break-inside: avoid; page-break-inside: avoid; min-width: 0; }
        .q .num { font-weight: bold; flex: none; }
        .q .qbody { flex: 1; min-width: 0; overflow-wrap: anywhere; }
        .katex-html { white-space: normal; }
        .qimg { margin: 4px 0; }
        .qimg img { max-width: 100%; max-height: 60mm; }
        .group { margin-bottom: 4px; }
        .gctx { margin: 0 0 8px; break-inside: avoid; break-after: avoid; }

        .answers-on .oi.is-correct { background: #ffff00; padding: 0 2px; -webkit-print-color-adjust: exact; print-color-adjust: exact; }

        .opts { break-inside: avoid; }
        .ans-space { height: calc(var(--lines, 3) * 1.9em); margin: 6px 0 2px; background-image: repeating-linear-gradient(to bottom, transparent 0, transparent calc(1.9em - 1px), #888 calc(1.9em - 1px), #888 1.9em); -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .ans-space.box { background: none; border: 1px solid #555; box-sizing: border-box; }
        .sq-ans { display: none; }
        .answers-on .sq-has-ans .ans-space { display: none; }
        .answers-on .sq-ans { display: block; background: #ffff00; padding: 2px 4px; -webkit-print-color-adjust: exact; print-color-adjust: exact; }

        .opt { margin-left: 10px; }
        .oi { display: inline-flex; gap: .3em; max-width: 100%; min-width: 0; }
        .oi .lb { flex: none; }
        .oi .tx { min-width: 0; overflow-wrap: anywhere; }
        .lay-l2 .opts.m-l2-row, .lay-l1 .opts.m-l1-row, .lay-p2 .opts.m-p2-row, .lay-p1 .opts.m-p1-row { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 4px 10px; margin-left: 10px; }
        .lay-l2 .opts.m-l2-grid, .lay-l1 .opts.m-l1-grid, .lay-p2 .opts.m-p2-grid, .lay-p1 .opts.m-p1-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 2px 12px; margin-left: 10px; }
        .lay-l2 .opts.m-l2-row .opt, .lay-l1 .opts.m-l1-row .opt, .lay-p2 .opts.m-p2-row .opt, .lay-p1 .opts.m-p1-row .opt,
        .lay-l2 .opts.m-l2-grid .opt, .lay-l1 .opts.m-l1-grid .opt, .lay-p2 .opts.m-p2-grid .opt, .lay-p1 .opts.m-p1-grid .opt { margin-left: 0; }

        @media screen and (max-width: 720px) {
            .sheet { padding: 12px; }
            .paper-columns { column-count: 1; }
        }
        @media print {
            body { background: none; }
            .no-print { display: none !important; }
            .sheet { width: auto !important; border: 0; padding: 0; margin: 0; }
        }
    </style>
    @if ($exporting)
        <style>{!! \App\Support\KatexCss::inline() !!}</style>
    @else
        <link rel="stylesheet" href="{{ asset('vendor/katex/katex.min.css') }}">
    @endif
</head>
<body>
    @unless ($exporting)
        @include('layouts._nav')
        <div class="toolbar-wrap no-print" id="main">
            <h1>{{ $paper->title }}</h1>
            <p class="meta">
                Saved paper #{{ $paper->id }} |
                {{ strtoupper($paper->type) }} |
                Class {{ $paper->subject->class_level }} - {{ $paper->subject->name }} |
                Chapters: {{ $paper->chapters->pluck('name')->implode(', ') }} |
                {{ $paper->questions->count() }} of {{ $paper->requested_count }} requested |
                Generated {{ \App\Support\DateFmt::stamp($paper->created_at) }}
            </p>
            <div class="toolbar">
                @if ($hasAnswers)
                    <label class="switch"><input type="checkbox" id="toggle-answers" @checked($answersOn)><span>Show Answer</span></label>
                @endif
                <span class="orient">
                    <strong>Page:</strong>
                    <label><input type="radio" name="orient" value="portrait" @checked($orientation === 'portrait')> Portrait</label>
                    <label><input type="radio" name="orient" value="landscape" @checked($orientation === 'landscape')> Landscape</label>
                </span>
                <span class="orient">
                    <strong>Sections:</strong>
                    <label><input type="radio" name="cols" value="2" @checked($cols === 2)> Two</label>
                    <label><input type="radio" name="cols" value="1" @checked($cols === 1)> One</label>
                </span>
                <label class="switch"><input type="checkbox" id="toggle-rule" @checked($rule) @disabled($cols === 1)><span>Divider line</span></label>
                <span class="fontpick">
                    <label>Bangla font
                        <select id="font-bn">
                            @foreach (\App\Support\PaperFonts::choices('bangla') as $key => $font)
                                <option value="{{ $key }}" @selected($key === $bn)>{{ $font['label'] }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>English font
                        <select id="font-en">
                            @foreach (\App\Support\PaperFonts::choices('english') as $key => $font)
                                <option value="{{ $key }}" @selected($key === $en)>{{ $font['label'] }}</option>
                            @endforeach
                        </select>
                    </label>
                </span>
                <button type="button" class="btn" onclick="window.print()"><svg class="ic"><use href="#i-printer"/></svg> Print</button>
                <button type="button" id="dl-pdf" class="btn btn-primary" @cannot('papers.download') hidden @endcannot onclick="window.print()"><svg class="ic"><use href="#i-download"/></svg> Save as PDF</button>
                <a id="dl-docx" @cannot('papers.download') hidden @endcannot class="btn btn-primary" data-base="{{ url('/papers/' . $paper->id . '/docx') }}" href="{{ url('/papers/' . $paper->id . '/docx') }}"><svg class="ic"><use href="#i-download"/></svg> Download DOCX</a>
                @if ($hasAnswers && class_exists(\App\Http\Controllers\AnswerSheetController::class))
                    <a class="btn" href="{{ url('/papers/' . $paper->id . '/answers') }}"><svg class="ic"><use href="#i-check"/></svg> Answer sheet</a>
                @endif
            </div>
            <p class="fonthint">Fonts without a file in <code>public\fonts</code> must be installed on this computer to appear; otherwise Nirmala UI is used.</p>
        </div>
    @endunless

    <div id="sheet" class="sheet orient-{{ $orientation }} cols-{{ $cols }} lay-{{ $lay }}{{ $answersOn ? ' answers-on' : '' }}{{ $rule ? '' : ' no-rule' }}">
        @include('papers._header')

        <div class="paper-columns">
            @foreach ($items as $item)
                @if ($item['kind'] === 'group')
                    @include('papers._group', ['group' => $item, 'answersAvailable' => $exporting ? $answersOn : true])
                @else
                    @include('papers._question', ['question' => $item['question'], 'number' => $item['number'], 'answersAvailable' => $exporting ? $answersOn : true])
                @endif
            @endforeach
        </div>
    </div>

    @unless ($exporting)
        <script>
            (function () {
                var sheet = document.getElementById('sheet');
                var pageStyle = document.getElementById('page-style');
                var toggle = document.getElementById('toggle-answers');
                var ruleToggle = document.getElementById('toggle-rule');
                var radios = document.querySelectorAll('input[name="orient"]');
                var colRadios = document.querySelectorAll('input[name="cols"]');
                var bnSel = document.getElementById('font-bn');
                var enSel = document.getElementById('font-en');
                var pdfLink = document.getElementById('dl-pdf');
                var docxLink = document.getElementById('dl-docx');
                var fonts = @json(\App\Support\PaperFonts::jsMap());
                var saveUrl = @json(url('/settings/fonts'));
                var csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                function stack() {
                    var en = fonts.english[enSel.value];
                    var bn = fonts.bangla[bnSel.value];
                    var names = [en.family, bn, 'Nirmala UI'].filter(function (v, i, a) { return a.indexOf(v) === i; });
                    return names.map(function (n) { return '"' + n + '"'; }).join(', ') + ', ' + en.generic;
                }

                function apply() {
                    var answers = toggle ? toggle.checked : false;
                    var orient = document.querySelector('input[name="orient"]:checked').value;
                    var cols = document.querySelector('input[name="cols"]:checked').value;

                    ruleToggle.disabled = cols === '1';
                    var rule = ruleToggle.checked;

                    sheet.className = 'sheet orient-' + orient + ' cols-' + cols
                        + ' lay-' + (orient === 'landscape' ? 'l' : 'p') + cols
                        + (answers ? ' answers-on' : '') + (rule ? '' : ' no-rule');
                    sheet.style.fontFamily = stack();
                    sheet.style.setProperty('--bn-font', '"' + fonts.bangla[bnSel.value] + '"');
                    pageStyle.textContent = '@page { size: A4 ' + orient + '; margin: 10mm; }';

                    var qs = '?answers=' + (answers ? 1 : 0) + '&orientation=' + orient
                        + '&cols=' + cols + '&rule=' + (rule ? 1 : 0)
                        + '&bn=' + encodeURIComponent(bnSel.value) + '&en=' + encodeURIComponent(enSel.value);
                    if (pdfLink.tagName === 'A') { pdfLink.href = pdfLink.getAttribute('data-base') + qs; }
                    docxLink.href = docxLink.getAttribute('data-base') + qs;

                    try { history.replaceState(null, '', location.pathname + qs); } catch (e) {}
                }

                function saveFonts() {
                    fetch(saveUrl, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                        body: JSON.stringify({ bangla: bnSel.value, english: enSel.value })
                    }).catch(function () {});
                }

                if (toggle) { toggle.addEventListener('change', apply); }
                ruleToggle.addEventListener('change', apply);
                radios.forEach(function (r) { r.addEventListener('change', apply); });
                colRadios.forEach(function (r) { r.addEventListener('change', apply); });
                bnSel.addEventListener('change', function () { apply(); saveFonts(); });
                enSel.addEventListener('change', function () { apply(); saveFonts(); });
                apply();
            })();
        </script>
    @endunless
    @unless ($exporting)
        @include('partials.math-client')
    @endunless
</body>
</html>