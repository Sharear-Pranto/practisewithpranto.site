<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $paper->title }}</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 30px auto; }
        .q { margin-bottom: 14px; }
        .opt { margin-left: 20px; }
        .meta { color: #555; font-size: 14px; }
        @page { size: A4 landscape; margin: 10mm; }
        .paper-columns { column-count: 2; column-gap: 10mm; column-rule: 1px solid #999; }
        .q { break-inside: avoid; }
        @media print {
            .no-print { display: none; }
            body { max-width: none; margin: 0; }
        }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/katex.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/katex.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/contrib/auto-render.min.js"></script>
</head>
<body>
    <div class="no-print">
        <p>
            <a href="{{ url('/paper') }}">Generate another paper</a> |
            <a href="{{ url('/questions') }}">All questions</a>
        </p>
        <h1>{{ $paper->title }}</h1>
        <p class="meta">
            Saved paper #{{ $paper->id }} |
            {{ strtoupper($paper->type) }} |
            Class {{ $paper->subject->class_level }} - {{ $paper->subject->name }} |
            Chapters: {{ $paper->chapters->pluck('name')->implode(', ') }} |
            {{ $paper->questions->count() }} of {{ $paper->requested_count }} requested |
            Generated {{ $paper->created_at->format('d M Y, H:i') }}
        </p>
        <p>
            <button type="button" onclick="window.print()">Print / Save as PDF</button>
            <a href="{{ url('/paper/pdf') }}?subject_id={{ $paper->subject_id }}&ids={{ $paper->questions->pluck('id')->implode(',') }}" target="_blank">Download PDF</a>
            <a href="{{ url('/paper/docx') }}?subject_id={{ $paper->subject_id }}&ids={{ $paper->questions->pluck('id')->implode(',') }}">Download DOCX</a>
        </p>
        <hr>
    </div>

    <div class="paper-columns">
        @foreach ($paper->questions as $i => $question)
            @include('papers._question', ['question' => $question, 'number' => $i + 1])
        @endforeach
            <div class="q">
                <strong>{{ $i + 1 }}.</strong>

                @if ($question->context)
                    <div>{{ $question->context }}</div>
                @endif

                @if ($question->type === 'mcq')
                    <div>{{ $question->question_text }}</div>
                    <div class="opt">(A) {{ $question->option_a }}</div>
                    <div class="opt">(B) {{ $question->option_b }}</div>
                    <div class="opt">(C) {{ $question->option_c }}</div>
                    <div class="opt">(D) {{ $question->option_d }}</div>
                @else
                            body { font-family: 'Nirmala UI', 'Kalpurush', 'SolaimanLipi', Arial, sans-serif; }
        .q { display: flex; gap: 6px; margin-bottom: 14px; }
        .q .num { font-weight: bold; flex: none; }
        .q .qbody { flex: 1; }
        .opt { margin-left: 10px; }->parts as $part)
                        <div class="opt">({{ $part->part_label }}) {{ $part->part_text }}</div>
                    @endforeach
                @endif
            </div>
        @endforeach
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            renderMathInElement(document.body, {
                delimiters: [
                    {left: '$$', right: '$$', display: true},
                    {left: '$', right: '$', display: false}
                ]
            });
        });
    </script>
</body>
</html>