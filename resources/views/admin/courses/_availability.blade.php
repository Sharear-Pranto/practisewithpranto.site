@php $a = $course->availability(); @endphp
@if ($course->expiry_enabled)
    <span class="badge st-{{ $a['key'] === 'open' ? 'ongoing' : ($a['key'] === 'upcoming' ? 'upcoming' : 'cancelled') }}">{{ $a['label'] }}</span>
    <span class="muted small">{{ $course->starts_at ? \App\Support\DateFmt::stamp($course->starts_at) : 'now' }} to {{ $course->ends_at ? \App\Support\DateFmt::stamp($course->ends_at) : '-' }}</span>
@else
    <span class="badge">No time limit</span>
@endif