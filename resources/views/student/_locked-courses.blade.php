@if ($locked->isNotEmpty())
    <div class="card locked-courses">
        <h2>Not available right now</h2>
        @foreach ($locked as $course)
            @php $a = $course->availability(); @endphp
            <div class="locked-row">
                <strong>{{ $course->title }}</strong>
                @if ($a['key'] === 'upcoming')
                    <span class="badge st-upcoming">Starts {{ \App\Support\DateFmt::stamp($course->starts_at) }}</span>
                @else
                    <span class="badge st-cancelled">Ended {{ \App\Support\DateFmt::stamp($course->ends_at) }}</span>
                @endif
            </div>
        @endforeach
        <p class="muted small">Please contact your teacher or the administrator if you need access again.</p>
    </div>
@endif