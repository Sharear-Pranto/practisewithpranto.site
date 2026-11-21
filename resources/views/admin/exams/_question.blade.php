@php
    $labels = \App\Support\Bangla::OPTION_LABELS;
    $options = ['A' => $q['option_a'], 'B' => $q['option_b'], 'C' => $q['option_c'], 'D' => $q['option_d']];
@endphp
<div class="card qcard">
    <div class="qmeta">
        <span class="badge">Q{{ $number }}</span>
        @if (!empty($q['group_context']))<span class="badge">Contextual group</span>@endif
        <span class="badge diff-{{ $q['difficulty'] ?? 'medium' }}">{{ ucfirst($q['difficulty'] ?? 'medium') }}</span>
        <span class="badge">{{ (float) $q['marks'] }} mark(s)</span>
        @if (!empty($q['source_question_id']))<span class="id">from question #{{ $q['source_question_id'] }}</span>@endif
    </div>

    @if (!empty($q['group_context']))
        <p class="qctx"><em>{{ $q['group_context'] }}</em></p>
    @endif
    @if (!empty($q['group_image']))
        <p><img class="qimage" src="{{ asset($q['group_image']) }}" alt=""></p>
    @endif
    @if (!empty($q['context']))
        <p class="qctx"><em>{{ $q['context'] }}</em></p>
    @endif
    @if (!empty($q['image']))
        <p><img class="qimage" src="{{ asset($q['image']) }}" alt=""></p>
    @endif

    <p class="qctx"><strong>{{ $q['question_text'] }}</strong></p>

    @foreach ($options as $letter => $text)
        <div class="optline {{ $showAnswer && $q['correct_option'] === $letter ? 'is-correct' : '' }}">({{ $labels[$letter] }}) {{ $text }} @if ($showAnswer && $q['correct_option'] === $letter)<svg class="ic"><use href="#i-check"/></svg>@endif</div>
    @endforeach

    @if ($showAnswer && !empty($q['explanation']))
        <div class="explain qctx"><strong>Explanation:</strong> {{ $q['explanation'] }}</div>
    @endif
</div>