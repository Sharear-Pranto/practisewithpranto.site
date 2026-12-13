@php
    $labels = \App\Support\Bangla::OPTION_LABELS;
    $isSq = $paper->type === 'sq';
    $forPdf = $forPdf ?? false;
    [$bn, $en] = \App\Support\PaperFonts::resolve(null, null);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @unless ($forPdf)
        <script>document.documentElement.className += ' js';</script>
        <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ file_exists(public_path('css/app.css')) ? filemtime(public_path('css/app.css')) : 0 }}">
        <script defer src="{{ asset('js/app.js') }}?v={{ file_exists(public_path('js/app.js')) ? filemtime(public_path('js/app.js')) : 0 }}"></script>
    @endunless
    <title>Answer sheet - {{ $paper->title }}</title>
    <style>{!! \App\Support\PaperFonts::fontFaces($forPdf ? ['bangla:' . $bn, 'english:' . $en] : null, $forPdf) !!}</style>
    <style>
        .answer-sheet { font-family: {!! \App\Support\PaperFonts::stack($bn, $en) !!}; font-size: 16px; line-height: normal; color: #000; }
        .answer-sheet .paper-header { text-align: center; margin-bottom: 14px; }
        .answer-sheet .ph-title { font-size: 20px; font-weight: bold; }
        .answer-sheet .ph-sub { font-size: 16px; }
        .answer-sheet .ph-sheet { font-size: 18px; font-weight: bold; margin-top: 6px; }
        table.answers { width: 100%; border-collapse: collapse; }
        table.answers td { border: 1px solid #000; padding: 8px 4px; text-align: center; font-size: 16px; height: 22px; }
        table.answers td.n { background: #f0f0f0; font-weight: bold; width: 5%; }
        table.answers td.a { width: 5%; }
        table.sq td { text-align: left; padding: 8px 10px; vertical-align: top; }
        table.sq td.n { width: 8%; text-align: center; }
        table.sq tr { break-inside: avoid; }
        .katex-html { white-space: normal; }
        body.pdf { max-width: 800px; margin: 30px auto; }
        @page { size: A4; margin: 15mm; }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff; }
            .container { padding: 0; max-width: none; }
            .answer-card { border: 0 !important; box-shadow: none !important; padding: 0 !important; }
        }
    </style>
    @if ($forPdf)
        <style>{!! \App\Support\KatexCss::inline() !!}</style>
    @else
        <link rel="stylesheet" href="{{ asset('vendor/katex/katex.min.css') }}">
    @endif
</head>
<body class="{{ $forPdf ? 'pdf' : '' }}">
    @unless ($forPdf)
        @include('layouts._nav')
        <main class="container narrow" id="main">
            <div class="page-head no-print">
                <div>
                    <h1>Answer sheet</h1>
                    <div class="muted">{{ $paper->title }}</div>
                </div>
                <div class="row-actions">
                    <a class="btn" href="{{ url('/papers/' . $paper->id) }}">Back to paper</a>
                    @if (in_array($paper->type, ['mcq', 'sq'], true))
                        <button type="button" class="btn" onclick="window.print()"><svg class="ic"><use href="#i-printer"/></svg> Print</button>
                        <a class="btn btn-primary" @cannot('papers.download') hidden @endcannot href="{{ url('/papers/' . $paper->id . '/answers/pdf') }}" target="_blank"><svg class="ic"><use href="#i-download"/></svg> Download PDF</a>
                        <a class="btn btn-primary" @cannot('papers.download') hidden @endcannot href="{{ url('/papers/' . $paper->id . '/answers/docx') }}"><svg class="ic"><use href="#i-download"/></svg> Download DOCX</a>
                    @endif
                </div>
            </div>
            <div class="card answer-card">
    @endunless

    <div class="answer-sheet">
        @if (!in_array($paper->type, ['mcq', 'sq'], true))
            <p>This is a CQ paper, so it has no answer sheet.</p>
        @else
            <div class="paper-header">
                @if ($paper->exam_title)
                    <div class="ph-title">{{ $paper->exam_title }}</div>
                @endif
                <div class="ph-sub">Class {{ $paper->subject->class_level }} - {{ $paper->subject->name }}</div>
                <div class="ph-sheet">{{ \App\Support\Bangla::LABEL_ANSWER_SHEET }}</div>
            </div>

            @if ($isSq)
                <table class="answers sq">
                    @foreach ($ordered as $i => $q)
                        <tr>
                            <td class="n">{{ \App\Support\Bangla::digits($i + 1) }}</td>
                            <td>{!! $q->answer_text ? \App\Support\MathHtml::render($q->answer_text) : '-' !!}</td>
                        </tr>
                    @endforeach
                </table>
            @else
                <table class="answers">
                    @foreach ($rows as $r => $row)
                        <tr>
                            @foreach ($row->values() as $k => $q)
                                <td class="n">{{ \App\Support\Bangla::digits($r * 5 + $k + 1) }}</td>
                                <td class="a">{{ $labels[\App\Support\OptionOrder::correctLetter($q) ?? ''] ?? '-' }}</td>
                            @endforeach
                            @for ($pad = $row->count(); $pad < 5; $pad++)
                                <td class="n"></td>
                                <td class="a"></td>
                            @endfor
                        </tr>
                    @endforeach
                </table>
            @endif
        @endif
    </div>

    @unless ($forPdf)
            </div>
        </main>
    @endunless
    @unless ($forPdf)
        @include('partials.math-client')
    @endunless
</body>
</html>