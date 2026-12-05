@php $student = $comment->student; @endphp
{{-- the student on the left, the teachers on the right --}}
<div class="cm-msg is-staff">
    <div class="cm-meta"><strong>{{ $student->name ?? 'Student' }}</strong><span>{{ \App\Support\DateFmt::stamp($comment->created_at) }}@if ($comment->edited_at) (edited)@endif</span></div>
    <div class="cm-text">{{ $comment->body }}</div>
</div>
@foreach ($replies as $reply)
    @if ($reply->author_role === 'staff')
        <div class="cm-msg is-mine">
            <div class="cm-meta"><strong>{{ $staff[$reply->user_id] ?? 'Teacher' }}</strong><span>{{ \App\Support\DateFmt::stamp($reply->created_at) }}</span></div>
            <div class="cm-text">{{ $reply->body }}</div>
        </div>
    @else
        <div class="cm-msg is-staff">
            <div class="cm-meta"><strong>{{ $student->name ?? 'Student' }}</strong><span>{{ \App\Support\DateFmt::stamp($reply->created_at) }}@if ($reply->edited_at) (edited)@endif</span></div>
            <div class="cm-text">{{ $reply->body }}</div>
        </div>
    @endif
@endforeach