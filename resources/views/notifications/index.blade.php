@extends($layout)
@section('title', 'Notifications')
@section('content')
    <div class="page-head">
        <div>
            <h1>Notifications @if ($unread > 0)<span class="badge st-keep">{{ $unread }} unread</span>@endif</h1>
            <div class="muted">Updates about your courses, examinations and results.</div>
        </div>
        @if ($unread > 0)
            <form method="POST" action="{{ route($prefix . '.notifications.read') }}">
                @csrf
                <button type="submit" class="btn">Mark all as read</button>
            </form>
        @endif
    </div>

    @forelse ($items as $item)
        <a class="notice {{ $item->read_at ? '' : 'unread' }}" href="{{ route($prefix . '.notifications.open', $item->id) }}">
            <div class="notice-title">{{ $item->title }} @unless ($item->read_at)<span class="notice-dot" aria-label="Unread"></span>@endunless</div>
            @if ($item->body)<div class="notice-body">{{ $item->body }}</div>@endif
            <div class="muted small">{{ \App\Support\DateFmt::stamp($item->created_at) }}</div>
        </a>
    @empty
        <div class="card empty">No notifications yet.</div>
    @endforelse

    @if ($items->hasPages())
        <div class="pager">
            @if ($items->onFirstPage())
                <span class="btn btn-sm disabled">Previous</span>
            @else
                <a class="btn btn-sm" href="{{ $items->previousPageUrl() }}">Previous</a>
            @endif
            <span class="muted">Page {{ $items->currentPage() }} of {{ $items->lastPage() }}</span>
            @if ($items->hasMorePages())
                <a class="btn btn-sm" href="{{ $items->nextPageUrl() }}">Next</a>
            @else
                <span class="btn btn-sm disabled">Next</span>
            @endif
        </div>
    @endif
@endsection