@php
    $options = ['A' => $q['option_a'], 'B' => $q['option_b'], 'C' => $q['option_c'], 'D' => $q['option_d']];
@endphp
<article class="mcq-card" style="margin-bottom: 14px;">
    <div class="mcq-head">
        <span class="mcq-no">Question {{ $number }}</span>
        <span class="review-result">
            @if (!empty($q['group_context']))<span class="badge">Contextual group</span>@endif
            <span class="badge diff-{{ $q['difficulty'] ?? 'medium' }}">{{ ucfirst($q['difficulty'] ?? 'medium') }}</span>
            <span class="badge">{{ (float) $q['marks'] }} mark(s)</span>
            @if (!empty($q['source_question_id']))<span class="qa-qid">from question #{{ $q['source_question_id'] }}</span>@endif
        </span>
    </div>

    @if (!empty($q['group_context']))
        <p class="mcq-context">{{ $q['group_context'] }}</p>
    @endif
    @if (!empty($q['group_image']))
        <img class="mcq-img" loading="lazy" decoding="async" src="{{ asset($q['group_image']) }}" alt="">
    @endif
    @if (!empty($q['context']))
        <p class="mcq-context">{{ $q['context'] }}</p>
    @endif
    @if (!empty($q['image']))
        <img class="mcq-img" loading="lazy" decoding="async" src="{{ asset($q['image']) }}" alt="">
    @endif

    <p class="mcq-text">{{ $q['question_text'] }}</p>

    @include('shared.mcq-options', ['options' => $options, 'correct' => $showAnswer ? $q['correct_option'] : null, 'selected' => null])

    @if ($showAnswer && !empty($q['explanation']))
        <div class="mcq-explain"><strong>Explanation:</strong> {{ $q['explanation'] }}</div>
    @endif
</article>