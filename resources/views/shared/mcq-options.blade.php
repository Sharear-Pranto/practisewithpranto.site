@php
    // the four answers of an MCQ, shown (not chosen). $correct = null keeps the right answer hidden.
    $labels = \App\Support\Bangla::OPTION_LABELS;
    $selected = $selected ?? null;
    $who = $who ?? 'Your';
    $reveal = ($correct ?? null) !== null;
@endphp
<div class="mcq-options" role="list">
    @foreach (['A', 'B', 'C', 'D'] as $letter)
        @php
            $text = $options[$letter] ?? null;
            $isCorrect = $reveal && $letter === $correct;
            $isPicked = $selected !== null && $selected === $letter;
            $isWrong = $reveal && $isPicked && !$isCorrect;
            $marks = array_filter([$isCorrect ? 'Correct answer' : null, $isPicked ? $who . ' answer' : null]);
        @endphp
        @if ($text !== null && $text !== '')
            <div class="mcq-opt is-static {{ $isCorrect ? 'is-correct' : '' }} {{ $isWrong ? 'is-wrong' : '' }} {{ (!$reveal && $isPicked) ? 'is-selected' : '' }}" role="listitem">
                <span class="mcq-letter">{{ $labels[$letter] }}</span>
                <span class="mcq-body">{{ $text }}</span>
                @if ($marks)
                    <span class="mcq-mark">{{ implode(' / ', $marks) }}</span>
                @endif
            </div>
        @endif
    @endforeach
</div>