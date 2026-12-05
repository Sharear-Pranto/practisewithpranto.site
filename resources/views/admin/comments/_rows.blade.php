@forelse ($comments as $c)
    <tr data-id="{{ $c->id }}">
        <td data-label="Student ID">
            @can('students.manage')
                <a href="{{ route('admin.students.show', $c->user_id) }}"><strong>{{ $c->student->student_id ?? '-' }}</strong></a>
            @else
                <strong>{{ $c->student->student_id ?? '-' }}</strong>
            @endcan
        </td>
        <td data-label="Student">{{ $c->student->name ?? '-' }}</td>
        <td data-label="Question ID">
            @can('questions.manage')
                <a href="{{ url('/questions/' . $c->question_id . '/edit') }}">{{ $c->question_id }}</a>
            @else
                {{ $c->question_id }}
            @endcan
        </td>
        <td data-label="Commented">
            {{ \App\Support\DateFmt::stamp($c->created_at) }}
            @if ($c->replies_count)
                <div class="muted small">{{ $c->replies_count }} {{ $c->replies_count === 1 ? 'more message' : 'more messages' }}</div>
            @endif
        </td>
        <td data-label="Comment" class="qctx">{{ \App\Support\MathText::limit($c->body, 140) }}</td>
        <td data-label="Status">
            @if ($c->status === 'hidden')
                <span class="badge">Hidden</span>
            @elseif ($c->status === 'answered')
                <span class="badge badge-sq">Answered</span>
            @else
                <span class="badge st-keep">Waiting for a reply</span>
            @endif
        </td>
        <td data-label=""><a class="btn btn-sm btn-primary" href="{{ route('admin.comments.show', $c->id) }}">Open</a></td>
    </tr>
@empty
    <tr><td colspan="7" class="muted">No comments here.</td></tr>
@endforelse