@php
    $labels = \App\Support\Bangla::OPTION_LABELS;
    $kind = (int) $q->mcq_kind;
    $isMcq = $q->type === 'mcq';
    $partLabel = $partLabels[$q->chapter_id] ?? null;
@endphp
<article class="qa-card" id="q-{{ $q->id }}" data-type="{{ $q->type }}">
    <header class="qa-card-head">
        <span class="badge badge-{{ $q->type }}">{{ strtoupper($q->type) }}</span>
        <span class="badge diff-{{ $q->difficulty ?? 'medium' }}">{{ ucfirst($q->difficulty ?? 'medium') }}</span>
        @if ($partLabel)
            <span class="badge">{{ $partLabel }}</span>
        @endif
        <span class="qa-qid">Question ID {{ $q->id }}</span>
        <button type="button" class="qa-comment btn btn-sm" data-comment="{{ $q->id }}" data-source="qa">Comment</button>
        <button type="button" class="qa-reveal btn btn-sm">Show answer</button>
    </header>

    @if ($q->context)
        <p class="mcq-context">{{ $q->context }}</p>
    @endif
    @if ($q->image_path)
        <img class="mcq-img" loading="lazy" decoding="async" src="{{ asset($q->image_path) }}" alt="">
    @endif

    @if ($isMcq && $kind === 3)
        @foreach ($q->linked as $child)
            <div class="qa-sub">
                @if ($child->image_path)
                    <img class="mcq-img" loading="lazy" decoding="async" src="{{ asset($child->image_path) }}" alt="">
                @endif
                <p class="mcq-text">{{ $child->question_text }}</p>
                @include('shared.mcq-options', ['options' => ['A' => $child->option_a, 'B' => $child->option_b, 'C' => $child->option_c, 'D' => $child->option_d], 'correct' => $child->correct_option])
                @if ($child->explanation)
                    <div class="mcq-explain qa-answer"><strong>Explanation:</strong> {{ $child->explanation }}</div>
                @endif
            </div>
        @endforeach
    @elseif ($isMcq)
        <p class="mcq-text">{{ $q->question_text }}</p>
        @include('shared.mcq-options', ['options' => ['A' => $q->option_a, 'B' => $q->option_b, 'C' => $q->option_c, 'D' => $q->option_d], 'correct' => $q->correct_option])
        @if ($q->explanation)
            <div class="mcq-explain qa-answer"><strong>Explanation:</strong> {{ $q->explanation }}</div>
        @endif
    @elseif ($q->type === 'sq')
        <p class="mcq-text">{{ $q->question_text }}</p>
        <div class="mcq-explain qa-answer"><strong>Answer:</strong> {{ $q->answer_text ?: 'Not available.' }}</div>
        @if ($q->explanation)
            <div class="mcq-explain qa-answer"><strong>Explanation:</strong> {{ $q->explanation }}</div>
        @endif
    @else
        @foreach ($q->parts as $part)
            <div class="qa-part">
                <p class="mcq-text"><span class="qa-part-label">({{ $labels[strtoupper($part->part_label)] ?? $part->part_label }})</span> {{ $part->part_text }}</p>
                @if (($part->answer_text ?? '') !== '' || $part->answer_image)
                    <div class="mcq-explain qa-answer">
                        <strong>Answer:</strong>
                        @if (($part->answer_text ?? '') !== '') {{ $part->answer_text }} @endif
                        @if ($part->answer_image)
                            <img class="qa-answer-img" loading="lazy" decoding="async" src="{{ asset($part->answer_image) }}" alt="">
                        @endif
                    </div>
                @endif
            </div>
        @endforeach
    @endif
</article>