@extends('layouts.student')
@section('title', 'Your Student ID')
@section('content')
    <div class="card id-card" style="max-width: 560px; margin: 0 auto 18px;">
        <h1 style="margin-bottom: 4px;">{{ $student->phone ? 'Your account is ready' : 'Your Student ID' }}</h1>
        <div class="id-label">Your Student ID</div>
        <div class="id-value" id="student-id-value">{{ $student->student_id }}</div>
        <p>Save this number. You need your <strong>Student ID</strong> and password every time you sign in.</p>
        <p class="muted small">It is permanent. It never changes, even if you change your phone number.</p>
        <button type="button" class="btn btn-lg" id="copy-id"><svg class="ic"><use href="#i-check"/></svg> Copy Student ID</button>
    </div>

    @unless ($student->phone)
        <div class="alert alert-warn" style="max-width: 560px; margin: 0 auto 18px;">
            <svg class="ic"><use href="#i-alert"/></svg>
            <div>Your account has no phone number yet. Please <a href="{{ route('student.account') }}">add your phone number</a> so your account can be recovered if you forget your password.</div>
        </div>
    @endunless

    <p style="text-align: center;"><a class="btn btn-primary btn-lg" href="{{ route('student.dashboard') }}">Continue to my dashboard</a></p>
@endsection

@push('scripts')
<script>
    document.getElementById('copy-id').addEventListener('click', function () {
        var button = this;
        var text = document.getElementById('student-id-value').textContent.trim();

        function done() {
            var label = button.lastChild;
            var old = label.textContent;
            label.textContent = ' Copied';
            setTimeout(function () { label.textContent = old; }, 1800);
        }

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(done, function () {});
        } else {
            var area = document.createElement('textarea');
            area.value = text;
            document.body.appendChild(area);
            area.select();
            try { document.execCommand('copy'); done(); } catch (e) {}
            document.body.removeChild(area);
        }
    });
</script>
@endpush