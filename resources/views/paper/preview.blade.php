@extends('layouts.app')
@section('title', 'Preview selection')

@push('head')
    <link rel="stylesheet" href="{{ asset('vendor/katex/katex.min.css') }}">
    <style>
        .pv .q { display: flex; gap: 6px; margin-bottom: 14px; min-width: 0; }
        .pv .q .num { font-weight: bold; flex: none; }
        .pv .q .qbody { flex: 1; min-width: 0; overflow-wrap: anywhere; }
        .pv .qimg img { max-width: 100%; max-height: 60mm; }
        .pv .opt { margin-left: 10px; }
        .pv .oi { display: inline-flex; gap: .3em; max-width: 100%; min-width: 0; }
        .pv .oi .lb { flex: none; }
        .pv .oi .tx { min-width: 0; overflow-wrap: anywhere; }
        .pv .opts.m-l2-row { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 4px 10px; margin-left: 10px; }
        .pv .opts.m-l2-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 2px 12px; margin-left: 10px; }
        .pv .opts.m-l2-row .opt, .pv .opts.m-l2-grid .opt { margin-left: 0; }
        .pv .ans-space.box { background: none; border: 1px solid #555; box-sizing: border-box; }
        .pv .gctx { margin: 0 0 10px; position: relative; }
        .pv .gwrap { border: 1px dashed #cbd5e1; border-radius: 8px; padding: 10px 12px; margin-bottom: 14px; background: #fafafa; }
        .pv .gwrap > .small { margin-bottom: 8px; }
        .pv .katex-html { white-space: normal; }
    </style>
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1>Preview selection</h1>
            <div class="muted">Review the questions below. Nothing is saved until you click Generate paper. Hover a question to see its ID.</div>
        </div>
        <div class="row-actions">
            <a class="btn" href="{{ $backUrl }}">Change settings</a>
            <a class="btn" href="{{ $shuffleUrl }}">Shuffle again</a>
        </div>
    </div>

    <div class="card">
        <div><strong>Class {{ $subject->class_level }} - {{ $subject->name }}</strong> <span class="badge badge-{{ $type }}">{{ strtoupper($type) }}</span></div>
        <div class="muted small">Chapters: {{ $chapterNames }}</div>
        @if ($header['rules_text'])
            <div class="muted small">Rules text ({{ $header['rules_position'] === 'before' ? 'before' : 'after' }} the line{{ $header['rules_italic'] ? ', italic' : '' }}): {{ \Illuminate\Support\Str::limit($header['rules_text'], 120) }}</div>
        @endif
        @if ($header['exam_title'] || $header['duration'] || $header['full_marks'])
            <div class="muted small">
                {{ $header['exam_title'] }}
                @if ($header['duration']) | Time: {{ $header['duration'] }} @endif
                @if ($header['full_marks']) | Full marks: {{ $header['full_marks'] }} @endif
            </div>
        @endif
    </div>

    @if ($shuffle)
        <div class="alert alert-ok">MCQ options are shuffled. The order shown below is the order the paper will be saved with, and the correct answers follow their options.</div>
    @endif

    @foreach ($selection['notes'] as $note)
        <div class="alert alert-warn">{{ $note }}</div>
    @endforeach

    <div class="card" style="padding:0;">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Type</th><th>Planned</th><th>Selected</th></tr>
                </thead>
                <tbody>
                    @foreach ($selection['rows'] as $row)
                        <tr>
                            <td>{{ $row['label'] }}</td>
                            <td>{{ $row['planned'] }} questions {{ $row['percent'] === null ? '' : '(' . $row['percent'] . '%)' }}</td>
                            <td>{{ $row['selected'] }} questions {{ $row['note'] ? '(' . $row['note'] . ')' : '' }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td><strong>Total</strong></td>
                        <td><strong>{{ $count }} questions</strong></td>
                        <td><strong>{{ $selection['total'] }} questions</strong>{{ $selection['groups'] > 0 ? ' in ' . $selection['groups'] . ' context group(s) plus single questions' : '' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <form method="POST" action="{{ url('/paper/confirm') }}" class="card">
        @csrf
        <input type="hidden" name="type" value="{{ $type }}">
        <input type="hidden" name="subject_id" value="{{ $subject->id }}">
        @foreach ($chapterIds as $id)
            <input type="hidden" name="chapter_ids[]" value="{{ $id }}">
        @endforeach
        <input type="hidden" name="count" value="{{ $count }}">
        <input type="hidden" name="exam_title" value="{{ $header['exam_title'] }}">
        <input type="hidden" name="duration" value="{{ $header['duration'] }}">
        <input type="hidden" name="full_marks" value="{{ $header['full_marks'] }}">
        <textarea name="rules_text" hidden>{{ $header['rules_text'] }}</textarea>
        <input type="hidden" name="rules_italic" value="{{ $header['rules_italic'] ? 1 : 0 }}">
        <input type="hidden" name="rules_position" value="{{ $header['rules_position'] }}">
        @foreach ($selection['tokens'] as $token)
            <input type="hidden" name="units[]" value="{{ $token }}">
        @endforeach
        @foreach ($orders as $questionId => $perm)
            <input type="hidden" name="orders[{{ $questionId }}]" value="{{ $perm }}">
        @endforeach
        <button type="submit" class="btn btn-primary btn-lg"><svg class="ic"><use href="#i-check"/></svg> Generate paper</button>
        <a class="btn btn-lg" href="{{ $shuffleUrl }}">Shuffle again</a>
    </form>

    <div class="card pv">
        @foreach ($selection['items'] as $item)
            @if ($item['kind'] === 'group')
                <div class="gwrap">
                    <div class="small muted">Contextual group - {{ $item['questions']->count() }} linked question(s), always printed together</div>
                    @include('papers._group', ['group' => $item, 'answersAvailable' => false])
                </div>
            @else
                @include('papers._question', ['question' => $item['question'], 'number' => $item['number'], 'answersAvailable' => false])
            @endif
        @endforeach
    </div>
@endsection

@push('scripts')
    @include('partials.math-client')
@endpush
