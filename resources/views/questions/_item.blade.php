@php
    $inGroup = $inGroup ?? false;
    $isMcq = $question->type === 'mcq';
    $isSq = $question->type === 'sq';
    $kind = (int) $question->mcq_kind;
    $linkedCount = ($isMcq && $kind === 3) ? $question->linked->count() : 0;
@endphp
<div class="{{ $inGroup ? 'subq' : 'card qcard' }}">
    <div class="qmeta">
        @if ($inGroup)
            <span class="badge">Q{{ $number }}</span>
        @endif
        <span class="badge badge-{{ $question->type }}">{{ $isMcq ? 'MCQ - Type ' . $kind : strtoupper($question->type) }}</span>
        @unless ($inGroup)
            <span class="badge">Class {{ $question->subject->class_level }} - {{ $question->subject->name }}</span>
            <span class="badge">{{ $question->chapter->name }}</span>
        @endunless
        <span class="badge diff-{{ $question->difficulty ?? 'medium' }}">{{ ucfirst($question->difficulty ?? 'medium') }}</span>@isset($question->papers_count)<span class="badge">Papers {{ $question->papers_count }}x</span><span class="badge">Exams {{ (int) ($question->exams_used ?? 0) }}x</span>@endisset<span class="id">#{{ $question->id }}</span>
    </div>

    @if ($question->context)
        <p class="qctx"><em>{{ $question->context }}</em></p>
    @endif

    @if ($isSq)
        <p class="qctx"><strong>{{ $question->question_text }}</strong></p>
    @endif

    @if ($question->image_path)
        <p><img class="qimage" src="{{ asset($question->image_path) }}" alt="Question image"></p>
    @endif

    @if ($isMcq && $kind === 3)
        @if ($linkedCount === 0)
            <div class="alert alert-warn">No linked questions. This context won't be used in papers until questions are linked to it.</div>
        @else
            <div class="muted small">{{ $linkedCount }} linked question(s), in order:</div>
            @foreach ($question->linked as $i => $child)
                @include('questions._item', ['question' => $child, 'inGroup' => true, 'number' => $i + 1])
            @endforeach
        @endif
    @elseif ($isMcq)
        <p><strong>{{ $question->question_text }}</strong></p>
        @foreach (['A' => 'option_a', 'B' => 'option_b', 'C' => 'option_c', 'D' => 'option_d'] as $letter => $field)
            <div class="optline {{ $question->correct_option === $letter ? 'is-correct' : '' }}">{{ $letter }}. {{ $question->{$field} }} @if ($question->correct_option === $letter)<svg class="ic"><use href="#i-check"/></svg>@endif</div>
        @endforeach
    @elseif ($isSq)
        <p class="qctx muted small"><strong>Answer:</strong> {{ $question->answer_text ?: 'not set' }}</p>
        <p class="muted small">Answer space: {{ (int) ($question->answer_lines ?? 3) }} line(s), {{ ($question->answer_style ?? 'lines') === 'box' ? 'empty box' : 'horizontal lines' }}</p>
    @else
        @foreach ($question->parts as $part)
            <div class="optline">({{ $part->part_label }}) {{ $part->part_text }}
                @if (($part->answer_text ?? '') !== '' || $part->answer_image)
                    <button type="button" class="btn btn-sm view-answer" data-target="ans-{{ $part->id }}">View Answer</button>
                @endif
            </div>
            @if (($part->answer_text ?? '') !== '' || $part->answer_image)
                <div class="cq-answer-box" id="ans-{{ $part->id }}" hidden>
                    @if (($part->answer_text ?? '') !== '')
                        <div class="qctx">{{ $part->answer_text }}</div>
                    @endif
                    @if ($part->answer_image)
                        <img class="ans-img" src="{{ asset($part->answer_image) }}" alt="Answer image">
                    @endif
                </div>
            @endif
        @endforeach
    @endif

    <div class="qactions">
        <a class="btn btn-sm" @cannot('questions.manage') hidden @endcannot href="{{ url('/questions/' . $question->id . '/edit') }}"><svg class="ic"><use href="#i-edit"/></svg> Edit</a>
        @if ($inGroup)
            <form method="POST" action="{{ url('/questions/' . $question->id . '/unlink') }}" @cannot('questions.manage') hidden @endcannot onsubmit="return confirm('Unlink question #{{ $question->id }} from its context? It will appear on its own again.');">
                @csrf
                <button type="submit" class="btn btn-sm">Unlink</button>
            </form>
        @elseif ($linkedCount > 0)
            <span class="btn btn-sm disabled" title="Unlink all its questions first">Delete</span>
        @else
            <form method="POST" action="{{ url('/questions/' . $question->id) }}" @cannot('questions.delete') hidden @endcannot onsubmit="return confirm('Delete question #{{ $question->id }}? It will also be removed from every saved paper that uses it.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger"><svg class="ic"><use href="#i-trash"/></svg> Delete</button>
            </form>
        @endif
    </div>
</div>