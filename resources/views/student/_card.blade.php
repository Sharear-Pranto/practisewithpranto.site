@php
    $inGroup = $inGroup ?? false;
    $isMcq = $question->type === 'mcq';
    $isSq = $question->type === 'sq';
    $kind = (int) $question->mcq_kind;
    $labels = \App\Support\Bangla::OPTION_LABELS;
@endphp
<div class="{{ $inGroup ? 'subq' : 'card qcard' }}">
    <div class="qmeta">
        @unless ($inGroup)
            <span class="badge badge-{{ $question->type }}">{{ strtoupper($question->type) }}</span>
            <span class="badge">Class {{ $question->subject->class_level }} - {{ $question->subject->name }}</span>
            <span class="badge">{{ $question->chapter->name }}</span>
        @endunless
        <span class="badge diff-{{ $question->difficulty ?? 'medium' }}">{{ ucfirst($question->difficulty ?? 'medium') }}</span>
    </div>

    @if ($question->context)
        <p class="qctx"><em>{{ $question->context }}</em></p>
    @endif
    @if ($question->image_path)
        <p><img class="qimage" src="{{ asset($question->image_path) }}" alt="Question image"></p>
    @endif

    @if ($isMcq && $kind === 3)
        @foreach ($question->linked as $child)
            @include('student._card', ['question' => $child, 'inGroup' => true])
        @endforeach
    @elseif ($isMcq)
        <p class="qctx"><strong>{{ $question->question_text }}</strong></p>
        @foreach (['A' => 'option_a', 'B' => 'option_b', 'C' => 'option_c', 'D' => 'option_d'] as $letter => $field)
            <div class="optline {{ $question->correct_option === $letter ? 'is-correct' : '' }}">({{ $labels[$letter] }}) {{ $question->{$field} }} @if ($question->correct_option === $letter)<svg class="ic"><use href="#i-check"/></svg>@endif</div>
        @endforeach
        @if ($question->explanation)
            <div class="explain qctx"><strong>Explanation:</strong> {{ $question->explanation }}</div>
        @endif
    @elseif ($isSq)
        <p class="qctx"><strong>{{ $question->question_text }}</strong></p>
        <div class="explain qctx"><strong>Answer:</strong> {{ $question->answer_text ?: 'Not available.' }}</div>
        @if ($question->explanation)
            <div class="explain qctx"><strong>Explanation:</strong> {{ $question->explanation }}</div>
        @endif
    @else
        @foreach ($question->parts as $part)
            <div class="optline">({{ $part->part_label }}) {{ $part->part_text }}</div>
            @if (($part->answer_text ?? '') !== '' || $part->answer_image)
                <div class="explain qctx">
                    <strong>Answer:</strong>
                    @if (($part->answer_text ?? '') !== '') {{ $part->answer_text }} @endif
                    @if ($part->answer_image)
                        <img class="ans-img" src="{{ asset($part->answer_image) }}" alt="Answer image">
                    @endif
                </div>
            @endif
        @endforeach
    @endif
</div>