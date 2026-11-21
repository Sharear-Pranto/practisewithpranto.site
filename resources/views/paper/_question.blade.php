<div class="q">
    <span class="num">{{ \App\Support\Bangla::digits($number) }}.</span>
    <div class="qbody">
        @if ($question->context)
            <div>{{ $question->context }}</div>
        @endif

        @if ($question->type === 'mcq')
            <div>{{ $question->question_text }}</div>
            <div class="opt">({{ \App\Support\Bangla::OPTION_LABELS['A'] }}) {{ $question->option_a }}</div>
            <div class="opt">({{ \App\Support\Bangla::OPTION_LABELS['B'] }}) {{ $question->option_b }}</div>
            <div class="opt">({{ \App\Support\Bangla::OPTION_LABELS['C'] }}) {{ $question->option_c }}</div>
            <div class="opt">({{ \App\Support\Bangla::OPTION_LABELS['D'] }}) {{ $question->option_d }}</div>
        @else
            @foreach ($question->parts as $part)
                <div class="opt">({{ $part->part_label }}) {{ $part->part_text }}</div>
            @endforeach
        @endif
    </div>
</div>