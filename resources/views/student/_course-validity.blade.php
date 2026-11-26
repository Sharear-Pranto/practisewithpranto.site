@if ($course->expiry_enabled && $course->ends_at)
    @php $left = max(0, $course->ends_at->getTimestamp() - now()->getTimestamp()); @endphp
    <div class="course-validity">
        <span class="muted small">Available until <strong>{{ \App\Support\DateFmt::stamp($course->ends_at) }}</strong></span>
        <span class="countdown-pill" data-countdown data-remaining="{{ $left }}" data-suffix=" left" data-reload="1">...</span>
    </div>
@endif