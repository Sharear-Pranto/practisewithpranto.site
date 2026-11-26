@extends('layouts.student')
@section('title', 'My account')
@section('content')
    <div class="page-head"><h1>My account</h1></div>

    <div class="card id-card">
        <div class="id-label">Your Student ID</div>
        <div class="id-value" data-copy="{{ $student->student_id }}" data-copy-label="Student ID copied" role="button" tabindex="0" title="Tap to copy">{{ $student->student_id }}</div>
        <div class="muted small">Permanent. It cannot be changed, even if you change your phone number or email.</div>
    </div>

    <form method="POST" action="{{ route('student.account.update') }}" class="card" style="max-width: 640px;">
        @csrf
        @method('PUT')
        <h2>Name and password</h2>

        <div class="field">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $student->name) }}" maxlength="100" required>
        </div>

        <div class="field">
            <label for="new_password">New password (leave empty to keep the current one)</label>
            <input type="password" id="new_password" name="new_password" autocomplete="new-password">
            <p class="hint">At least 8 characters, with letters and numbers. Changing it signs you out on other devices.</p>
        </div>

        <div class="field">
            <label for="new_password_confirmation">Confirm new password</label>
            <input type="password" id="new_password_confirmation" name="new_password_confirmation" autocomplete="new-password">
        </div>

        <div class="field">
            <label for="current_password">Current password (required to save)</label>
            <input type="password" id="current_password" name="current_password" autocomplete="current-password" required>
        </div>

        <button type="submit" class="btn btn-primary">Save changes</button>
    </form>

    <div class="card" style="max-width: 640px;">
        <h2>Phone number</h2>
        <p>
            @if ($student->phone)
                <strong>{{ \App\Support\Phone::display($student->phone) }}</strong>
                <span class="badge {{ $student->phone_verified_at ? 'badge-sq' : '' }}">{{ $student->phone_verified_at ? 'Verified' : 'Not verified' }}</span>
            @else
                <span class="muted">No phone number saved yet.</span>
            @endif
        </p>

        @if ($pendingPhone)
            <form method="POST" action="{{ route('student.phone.verify') }}" class="field">
                @csrf
                <p>We sent a 6-digit code to <strong>{{ \App\Support\Phone::display($pendingPhone->target) }}</strong>. It works for 10 minutes.</p>
                <label for="phone_code">Code</label>
                <input type="text" id="phone_code" name="code" inputmode="numeric" maxlength="6" autocomplete="one-time-code" required>
                <button type="submit" class="btn btn-primary btn-sm" style="margin-top: 10px;">Confirm phone number</button>
            </form>
            <form method="POST" action="{{ route('student.phone.resend') }}">
                @csrf
                <button type="submit" class="btn btn-sm">Send a new code</button>
            </form>
            <hr>
        @endif

        <form method="POST" action="{{ route('student.phone.start') }}">
            @csrf
            <h3>{{ $student->phone ? 'Change or verify your phone number' : 'Add your phone number' }}</h3>
            <p class="hint">A code is sent to the number to confirm it. To verify your current number, enter it again.</p>
            <div class="field">
                <label for="phone">Mobile number</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}" inputmode="tel" placeholder="01712345678" required>
            </div>
            <div class="field">
                <label for="phone_password">Current password</label>
                <input type="password" id="phone_password" name="current_password" autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Send verification code</button>
        </form>
    </div>

    <div class="card" style="max-width: 640px;">
        <h2>Recovery email <span class="badge {{ $student->recovery_email ? 'badge-sq' : '' }}">{{ $student->recovery_email ? 'Verified' : 'Not verified' }}</span></h2>
        <p class="muted small">Optional. It is only used to recover your password, and only after it is verified. Without a verified recovery email, the recovery code is sent to your phone number.</p>
        <p>
            @if ($student->recovery_email)
                <strong>{{ $student->recovery_email }}</strong>
            @else
                <span class="muted">No recovery email added.</span>
            @endif
        </p>

        @if ($pendingEmail)
            <form method="POST" action="{{ route('student.email.verify') }}" class="field">
                @csrf
                <p>We sent a 6-digit code to <strong>{{ $pendingEmail->target }}</strong>. It works for 10 minutes. This address is not saved until you enter the code.</p>
                <label for="email_code">Code</label>
                <input type="text" id="email_code" name="code" inputmode="numeric" maxlength="6" autocomplete="one-time-code" required>
                <button type="submit" class="btn btn-primary btn-sm" style="margin-top: 10px;">Confirm email</button>
            </form>
            <form method="POST" action="{{ route('student.email.resend') }}">
                @csrf
                <button type="submit" class="btn btn-sm">Send a new code</button>
            </form>
            <hr>
        @endif

        <form method="POST" action="{{ route('student.email.start') }}">
            @csrf
            <h3>{{ $student->recovery_email ? 'Change recovery email' : 'Add a recovery email' }}</h3>
            <div class="field">
                <label for="email">Email address</label>
                <input type="text" id="email" name="email" value="{{ old('email') }}" inputmode="email" required>
            </div>
            <div class="field">
                <label for="email_password">Current password</label>
                <input type="password" id="email_password" name="current_password" autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Send verification code</button>
        </form>

        @if ($student->recovery_email)
            <hr>
            <form method="POST" action="{{ route('student.email.remove') }}" onsubmit="return confirm('Remove your recovery email?');">
                @csrf
                @method('DELETE')
                <h3>Remove recovery email</h3>
                <div class="field">
                    <label for="remove_password">Current password</label>
                    <input type="password" id="remove_password" name="current_password" autocomplete="current-password" required>
                </div>
                <button type="submit" class="btn btn-danger btn-sm">Remove recovery email</button>
            </form>
        @endif
    </div>
@endsection