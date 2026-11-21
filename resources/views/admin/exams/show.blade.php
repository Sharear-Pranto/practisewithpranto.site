@extends('layouts.app')
@section('title', $exam->title)

@push('head')
    <link rel="stylesheet" href="{{ asset('vendor/katex/katex.min.css') }}">
    <script defer src="{{ asset('vendor/katex/katex.min.js') }}"></script>
    <script defer src="{{ asset('vendor/katex/contrib/auto-render.min.js') }}"></script>
@endpush

@section('content')
    @php
        $phase = $exam->phase();
        $cancelled = $exam->status === 'cancelled';
        $v = $exam->currentVersion;
        $number = 0;
    @endphp

    <div class="page-head">
        <div>
            <h1>{{ $exam->title }}
                <span class="badge st-{{ $phase }}">{{ ucfirst($phase) }}</span>
                @if ($exam->unpublished_changes)<span class="badge st-keep">Unpublished changes</span>@endif
            </h1>
            <div class="muted">{{ $exam->course->title }} &middot; Class {{ $exam->subject->class_level }} - {{ $exam->subject->name }} &middot; {{ $exam->chapters->pluck('name')->implode(', ') }}</div>
        </div>
        <div class="row-actions">
            <a class="btn" href="{{ route('admin.exams.index') }}">All examinations</a>
            <a class="btn" href="{{ route('admin.exams.preview', $exam) }}">Preview</a>
            @can('exams.create')
                @unless ($cancelled)
                    <a class="btn" href="{{ route('admin.exams.edit', $exam) }}">Edit settings</a>
                @endunless
            @endcan
        </div>
    </div>

    <div class="card">
        <div class="stat-grid" style="margin: 0;">
            <div><div class="stat-value">{{ $count }}</div><div class="muted small">Questions in the draft</div></div>
            <div><div class="stat-value">{{ (float) $total }}</div><div class="muted small">Total marks ({{ (float) $perQ }} per question)</div></div>
            <div><div class="stat-value">{{ $exam->duration_minutes ?: '-' }}</div><div class="muted small">Minutes</div></div>
            <div><div class="stat-value" style="font-size: 20px;">{{ $exam->negative_marking ? '-' . $exam->negative_value : 'None' }}</div><div class="muted small">Negative marking per wrong answer</div></div>
        </div>
        <p class="muted small" style="margin: 12px 0 0;">
            @if ($exam->starts_at && $exam->ends_at)
                Draft schedule: {{ \App\Support\DateFmt::stamp($exam->starts_at) }} to {{ \App\Support\DateFmt::stamp($exam->ends_at) }}.
            @else
                The schedule is not set yet.
            @endif
            Shuffle questions: {{ $exam->shuffle_questions ? 'yes' : 'no' }}, shuffle options: {{ $exam->shuffle_options ? 'yes' : 'no' }}, one device only: {{ $exam->single_session ? 'yes' : 'no' }}, record suspicious activity: {{ $exam->log_activity ? 'yes' : 'no' }}, answers visible only after closing: {{ $exam->review_after_close ? 'yes' : 'no' }}.
        </p>
    </div>

    <div class="card">
        <h2>Publishing</h2>
        @if ($cancelled)
            <p class="muted">This examination was cancelled. It stays on record, and any results are kept.</p>
        @else
            @if ($v)
                <p>Students get <strong>version {{ $v->version }}</strong>, published {{ \App\Support\DateFmt::stamp($v->published_at) }}. It is a permanent copy of {{ $v->question_count }} questions and {{ (float) $v->total_marks }} marks, open from {{ \App\Support\DateFmt::stamp($v->starts_at) }} to {{ \App\Support\DateFmt::stamp($v->ends_at) }}.</p>
                @if ($exam->unpublished_changes)
                    <p class="muted small">You changed the working copy after publishing. Students do not see the changes until you republish.</p>
                @endif
            @else
                <p class="muted">Not published. Students cannot see it yet.</p>
            @endif

            <div class="row-actions">
                @can('exams.publish')
                    @if (!$v || $exam->unpublished_changes)
                        <form method="POST" action="{{ route('admin.exams.publish', $exam) }}" onsubmit="return confirm('{{ $v ? 'Republish' : 'Publish' }} this examination? A permanent copy of the questions will be saved.');">
                            @csrf
                            <button type="submit" class="btn btn-primary">{{ $v ? 'Republish (new version)' : 'Publish' }}</button>
                        </form>
                    @endif
                    @if ($v)
                        <form method="POST" action="{{ route('admin.exams.unpublish', $exam) }}" onsubmit="return confirm('Unpublish this examination? It goes back to a draft.');">
                            @csrf
                            <button type="submit" class="btn">Unpublish</button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('admin.exams.cancel', $exam) }}" onsubmit="return confirm('Cancel this examination? Students will not be able to start it. This cannot be undone.');">
                        @csrf
                        <button type="submit" class="btn btn-danger">Cancel examination</button>
                    </form>
                @endcan
            </div>
        @endif

        @can('exams.delete')
            <hr>
            @if ($attempts > 0)
                <p class="muted small">{{ $attempts }} student attempt(s) exist, so this examination cannot be deleted.</p>
            @else
                <form method="POST" action="{{ route('admin.exams.destroy', $exam) }}" onsubmit="return confirm('Delete this examination for good?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Delete examination</button>
                </form>
            @endif
        @endcan
    </div>

    <div class="card" style="padding: 0;">
        <div style="padding: 16px 18px 6px;">
            <h2>Questions ({{ $count }})</h2>
            <div class="muted small">The order here is the base order. Contextual groups always stay together.</div>
        </div>
        @forelse ($units as $unit)
            <div class="exam-unit">
                <div class="exam-unit-body">
                    @if ($unit['group'])
                        <div class="muted small"><strong>Contextual group</strong> (ID {{ $unit['group']->id }})</div>
                        <div class="qctx small" style="margin-bottom: 6px;"><em>{{ \Illuminate\Support\Str::limit($unit['group']->context, 220) }}</em></div>
                    @endif
                    @foreach ($unit['questions'] as $question)
                        @php $number++; @endphp
                        <div class="qctx"><strong>{{ $number }}.</strong> {{ \Illuminate\Support\Str::limit($question->question_text, 200) }}
                            <span class="badge diff-{{ $question->difficulty ?? 'medium' }}">{{ ucfirst($question->difficulty ?? 'medium') }}</span>
                            <span class="muted small">#{{ $question->id }} &middot; {{ $question->chapter->name }}</span>
                        </div>
                    @endforeach
                </div>
                @can('exams.create')
                    @unless ($cancelled)
                        <form method="POST" action="{{ route('admin.exams.questions.remove', $exam) }}" onsubmit="return confirm('Remove this from the examination?');">
                            @csrf
                            <input type="hidden" name="unit" value="{{ $unit['token'] }}">
                            <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                        </form>
                    @endunless
                @endcan
            </div>
        @empty
            <p class="muted" style="padding: 0 18px 16px;">No questions yet. Add some below.</p>
        @endforelse
    </div>

    @can('exams.create')
        @unless ($cancelled)
            <div class="card">
                <h2>Add random questions</h2>
                <form method="POST" action="{{ route('admin.exams.questions.random', $exam) }}" class="inline-form">
                    @csrf
                    <input type="number" name="count" min="1" max="200" value="10" style="width: 110px;" required>
                    <select name="difficulty">
                        <option value="">Any difficulty (also contextual groups)</option>
                        @foreach (['easy' => 'Easy', 'medium' => 'Medium', 'hard' => 'Hard'] as $value => $label)
                            <option value="{{ $value }}">{{ $label }} only</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm">Add random questions</button>
                </form>
                <p class="hint">Questions come from the chapters of this examination and are never added twice. Contextual groups are added whole.</p>
            </div>

            <div class="card">
                <h2>Choose questions</h2>

                <form method="GET" action="{{ route('admin.exams.show', $exam) }}" class="inline-form" style="margin-bottom: 12px;">
                    <select name="chapter_id">
                        <option value="">All chapters</option>
                        @foreach ($exam->chapters as $chapter)
                            <option value="{{ $chapter->id }}" @selected((string) request('chapter_id') === (string) $chapter->id)>{{ $chapter->name }}</option>
                        @endforeach
                    </select>
                    <select name="difficulty">
                        <option value="">Any difficulty</option>
                        @foreach (['easy' => 'Easy', 'medium' => 'Medium', 'hard' => 'Hard'] as $value => $label)
                            <option value="{{ $value }}" @selected(request('difficulty') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search text">
                    <button type="submit" class="btn btn-sm">Filter</button>
                    <a class="btn btn-sm" href="{{ route('admin.exams.show', $exam) }}">Reset</a>
                </form>

                <form method="POST" action="{{ route('admin.exams.questions.add', $exam) }}">
                    @csrf

                    @if ($groups->isNotEmpty())
                        <h3>Contextual groups</h3>
                        @foreach ($groups as $group)
                            <label class="perm">
                                <input type="checkbox" name="units[]" value="g:{{ $group->id }}">
                                <span><strong>Group of {{ $group->linked->count() }} questions</strong> (ID {{ $group->id }}, {{ $group->chapter->name }}): <span class="qctx">{{ \Illuminate\Support\Str::limit($group->context, 160) }}</span></span>
                            </label>
                        @endforeach
                    @endif

                    <h3>Single questions</h3>
                    @if ($single->isEmpty())
                        <p class="muted small">No more matching questions are available.</p>
                    @else
                        <label class="perm"><input type="checkbox" id="pick-all"><span><strong>Select all on this page</strong></span></label>
                        @foreach ($single as $question)
                            <label class="perm">
                                <input type="checkbox" class="pick" name="units[]" value="q:{{ $question->id }}">
                                <span><span class="qctx">{{ \Illuminate\Support\Str::limit(($question->context ? $question->context . ' ' : '') . $question->question_text, 200) }}</span>
                                    <span class="badge diff-{{ $question->difficulty ?? 'medium' }}">{{ ucfirst($question->difficulty ?? 'medium') }}</span>
                                    <span class="muted small">#{{ $question->id }} &middot; {{ $question->chapter->name }}</span></span>
                            </label>
                        @endforeach
                    @endif

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Add the ticked questions</button>
                    </div>
                </form>

                @if ($single->hasPages())
                    <div class="pager">
                        @if ($single->onFirstPage())
                            <span class="btn btn-sm disabled">Previous</span>
                        @else
                            <a class="btn btn-sm" href="{{ $single->previousPageUrl() }}">Previous</a>
                        @endif
                        <span class="muted">Page {{ $single->currentPage() }} of {{ $single->lastPage() }}</span>
                        @if ($single->hasMorePages())
                            <a class="btn btn-sm" href="{{ $single->nextPageUrl() }}">Next</a>
                        @else
                            <span class="btn btn-sm disabled">Next</span>
                        @endif
                    </div>
                @endif
            </div>
        @endunless
    @endcan

    <div class="card" style="padding: 0;">
        <div style="padding: 16px 18px 6px;"><h2>Published versions</h2></div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Version</th><th>Published</th><th>Questions</th><th>Marks</th><th>Opens</th><th>Closes</th><th></th></tr></thead>
                <tbody>
                    @forelse ($versions as $version)
                        <tr>
                            <td><strong>{{ $version->version }}</strong> @if ($exam->published_version_id === $version->id)<span class="badge badge-sq">Current</span>@endif</td>
                            <td>{{ \App\Support\DateFmt::stamp($version->published_at) }}</td>
                            <td>{{ $version->question_count }}</td>
                            <td>{{ (float) $version->total_marks }}</td>
                            <td>{{ \App\Support\DateFmt::stamp($version->starts_at) }}</td>
                            <td>{{ \App\Support\DateFmt::stamp($version->ends_at) }}</td>
                            <td><a class="btn btn-sm" href="{{ route('admin.exams.version', [$exam, $version]) }}">View</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="muted">Nothing has been published yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @can('results.view')
        <div class="card" style="padding: 0;">
            <div style="padding: 16px 18px 6px;">
                <h2>Student attempts ({{ $attemptRows->count() }}) <a class="btn btn-sm" href="{{ route('admin.results.index', ['exam_id' => $exam->id]) }}">Results and ranking</a> <a class="btn btn-sm" href="{{ route('admin.exams.analytics', $exam) }}">Analytics</a></h2>
                <div class="muted small">Overdue attempts are closed automatically. Full results and analytics come with the results part.</div>
            </div>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Student ID</th><th>Name</th><th>Status</th><th>Started</th><th>Submitted</th><th>Marks</th><th>Activity</th></tr></thead>
                    <tbody>
                        @forelse ($attemptRows as $row)
                            <tr>
                                <td><strong>{{ $row->student->student_id ?? '-' }}</strong></td>
                                <td>{{ $row->student->name ?? '-' }}</td>
                                <td><span class="badge {{ $row->status === 'submitted' ? 'badge-sq' : 'st-keep' }}">{{ $row->status === 'submitted' ? 'Submitted' : 'In progress' }}</span> @if ($row->submit_reason === 'timeout')<span class="muted small">timed out</span>@endif</td>
                                <td>{{ \App\Support\DateFmt::stamp($row->started_at) }}</td>
                                <td>{{ $row->submitted_at ? \App\Support\DateFmt::stamp($row->submitted_at) : '-' }}</td>
                                <td>{{ $row->score !== null ? (float) $row->score . ' / ' . (float) $row->version->total_marks : '-' }}</td>
                                <td><a href="{{ route('admin.exams.attempt', [$exam, $row]) }}">{{ $row->events_count }} event(s)</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="muted">No student has started this examination yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endcan

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var all = document.getElementById('pick-all');

            if (all) {
                all.addEventListener('change', function () {
                    document.querySelectorAll('.pick').forEach(function (box) { box.checked = all.checked; });
                });
            }

            if (typeof renderMathInElement === 'function') {
                renderMathInElement(document.body, {
                    delimiters: [
                        {left: '$$', right: '$$', display: true},
                        {left: '$', right: '$', display: false}
                    ]
                });
            }
        });
    </script>
    @endpush
@endsection