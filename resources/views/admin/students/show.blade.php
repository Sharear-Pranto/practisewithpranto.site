@extends('layouts.app')
@section('title', $student->name)
@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $student->name }} <span class="badge {{ $student->isActive() ? 'badge-sq' : '' }}">{{ ucfirst($student->status) }}</span></h1>
            <div class="muted">Registered {{ \App\Support\DateFmt::stamp($student->created_at) }} &middot; last sign-in {{ $student->last_login_at ? \App\Support\DateFmt::stamp($student->last_login_at) : 'never' }}</div>
        </div>
        <a class="btn" href="{{ route('admin.students.index') }}">All students</a>
    </div>

    <div class="card id-card">
        <div class="id-label">Student ID</div>
        <div class="id-value">{{ $student->student_id ?: '-' }}</div>
        <div class="muted small">Permanent. It cannot be changed.</div>
    </div>

    <div class="card">
        <h2>Contact and recovery</h2>
        <div class="table-wrap">
            <table class="table">
                <tbody>
                    <tr>
                        <td style="width: 200px;"><strong>Phone number</strong></td>
                        <td>
                            {{ \App\Support\Phone::display($student->phone) }}
                            @if ($student->phone)
                                <span class="badge {{ $student->phone_verified_at ? 'badge-sq' : '' }}">{{ $student->phone_verified_at ? 'Verified' : 'Not verified' }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Recovery email</strong></td>
                        <td>
                            @if ($student->recovery_email)
                                {{ $student->recovery_email }} <span class="badge badge-sq">Verified</span>
                                <form method="POST" action="{{ route('admin.students.email.remove', $student) }}" onsubmit="return confirm('Remove the recovery email of this student?');" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                                </form>
                            @else
                                <span class="muted">None. Password recovery uses the phone number.</span>
                            @endif
                        </td>
                    </tr>
                    @if ($student->email)
                        <tr>
                            <td><strong>Old sign-in email</strong></td>
                            <td>{{ $student->email }} <span class="muted small">(from before phone registration; works for sign-in only until a phone number is added)</span></td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <form method="POST" action="{{ route('admin.students.phone', $student) }}" class="inline-form" style="margin-top: 12px;">
            @csrf
            <input type="text" name="phone" placeholder="New phone number" inputmode="tel" required>
            <button type="submit" class="btn btn-primary btn-sm">Set phone number</button>
        </form>
        <p class="hint">A number set here shows as "Not verified" until the student verifies it.</p>
    </div>

    <div class="card">
        <h2>Account status</h2>
        <p class="muted small">Inactive and suspended students cannot sign in, and are signed out immediately.</p>
        <form method="POST" action="{{ route('admin.students.status', $student) }}" class="inline-form">
            @csrf
            <select name="status">
                @foreach (['active' => 'Active', 'inactive' => 'Inactive', 'suspended' => 'Suspended'] as $value => $label)
                    <option value="{{ $value }}" @selected($student->status === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Update status</button>
        </form>
    </div>

    <div class="card">
        <h2>Course access</h2>
        @if ($enrolled->isEmpty())
            <p class="muted small">Not enrolled in any course.</p>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Course</th><th>Since</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($enrolled as $course)
                            <tr>
                                <td>{{ $course->title }}</td>
                                <td>{{ \App\Support\DateFmt::stamp($course->pivot->created_at) }}</td>
                                <td>
                                    @if ($canRemove($course))
                                        <form method="POST" action="{{ route('admin.students.unenroll', [$student, $course]) }}" onsubmit="return confirm('Remove access to this course? Past exam records are kept.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Remove access</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if ($available->isNotEmpty())
            <form method="POST" action="{{ route('admin.students.enroll', $student) }}" class="inline-form" style="margin-top: 12px;">
                @csrf
                <select name="course_id" required>
                    <option value="">Choose a course</option>
                    @foreach ($available as $course)
                        <option value="{{ $course->id }}">{{ $course->title }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Give access</button>
            </form>
        @endif
    </div>

    <div class="card">
        <h2>Reset password</h2>
        <form method="POST" action="{{ route('admin.students.password', $student) }}" style="max-width: 420px;">
            @csrf
            <div class="field">
                <label for="password">New password</label>
                <input type="password" id="password" name="password" autocomplete="new-password" required>
            </div>
            <div class="field">
                <label for="password_confirmation">Confirm new password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Change password</button>
        </form>
    </div>

    <div class="card">
        <h2>Activity</h2>
        @can('results.view')
            <h3>Examinations</h3>
            @php $taken = $examResults ?? collect(); @endphp
            @if ($taken->isEmpty())
                <p class="muted small">No examination taken yet.</p>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>Examination</th><th>Status</th><th>Marks</th><th>Submitted</th><th></th></tr></thead>
                        <tbody>
                            @foreach ($taken as $a)
                                <tr>
                                    <td>{{ $a->exam->title }}</td>
                                    <td>{{ $a->status === 'submitted' ? 'Submitted' : 'In progress' }}</td>
                                    <td>{{ $a->score !== null ? (float) $a->score . ' / ' . (float) $a->version->total_marks : '-' }} @if ($a->adjusted)<span class="badge st-keep">Adjusted</span>@endif</td>
                                    <td>{{ $a->submitted_at ? \App\Support\DateFmt::stamp($a->submitted_at) : '-' }}</td>
                                    <td><a class="btn btn-sm" href="{{ route('admin.results.show', $a) }}">Open</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endcan
        <h3>MCQ practice</h3>
        <p>Answers: <strong>{{ $practice['total'] }}</strong> ({{ $practice['unique'] }} different questions) &middot; Correct: <strong>{{ $practice['correct'] }}</strong> &middot; Incorrect: <strong>{{ $practice['wrong'] }}</strong> &middot; Accuracy: <strong>{{ $practice['accuracy'] }}%</strong></p>
        @php $practised = array_values(array_filter($practice['chapters'], fn ($r) => $r['attempts'] > 0)); @endphp
        @if ($practised)
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Chapter</th><th>Answered</th><th>Correct</th><th>Accuracy</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach ($practised as $row)
                            <tr>
                                <td>{{ $row['name'] }} <span class="muted small">{{ $row['subject'] }}</span></td>
                                <td>{{ $row['attempts'] }}</td>
                                <td>{{ $row['correct'] }}</td>
                                <td>{{ $row['accuracy'] }}%</td>
                                <td><span class="badge st-{{ $row['status'] }}">{{ $row['label'] }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="muted small">No practice yet.</p>
        @endif
    </div>

    <div class="card">
        <h2>Delete student</h2>
        <p class="muted small">The account is hidden and signed out, but the records stay and the account can be restored from the Deleted filter.</p>
        <form method="POST" action="{{ route('admin.students.destroy', $student) }}" onsubmit="return confirm('Delete {{ addslashes($student->name) }}?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Delete student</button>
        </form>
    </div>
@endsection