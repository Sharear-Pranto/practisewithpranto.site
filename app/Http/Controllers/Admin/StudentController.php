<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\ExamAttempt;
use App\Models\User;
use App\Support\Activity;
use App\Support\PracticeStats;
use App\Support\StudentScope;
use App\Support\Phone;
use App\Support\StudentId;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StudentController extends Controller
{
    private function authorizeStudent(User $actor, User $student): void
    {
        abort_unless(User::studentsVisibleTo($actor)->whereKey($student->id)->exists(), 404);
    }

    private function accessibleCourses(User $actor)
    {
        $query = Course::query();
        $ids = $actor->accessibleCourseIds();

        if ($ids !== null) {
            $query->whereIn('id', $ids);
        }

        return $query->orderBy('title');
    }

    public function index(Request $request)
    {
        $actor = $request->user();
        $trashed = $request->query('status') === 'deleted';

        $query = User::studentsVisibleTo($actor, $trashed)->withCount('enrolledCourses');

        if (!$trashed && in_array($request->query('status'), ['active', 'inactive', 'suspended'], true)) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('course_id')) {
            $courseId = (int) $request->query('course_id');
            $query->whereHas('enrolledCourses', fn ($c) => $c->where('courses.id', $courseId));
        }

        if ($request->filled('q')) {
            $term = trim((string) $request->query('q'));
            $like = '%' . $term . '%';
            $phone = Phone::normalize($term);
            $digits = ltrim(StudentId::clean($term), '0');

            $query->where(function ($w) use ($like, $phone, $digits) {
                $w->where('name', 'like', $like)
                    ->orWhere('student_id', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('recovery_email', 'like', $like);

                if ($phone) {
                    $w->orWhere('phone', $phone);
                } elseif (strlen($digits) >= 3) {
                    $w->orWhere('phone', 'like', '%' . $digits . '%');
                }
            });
        }

        return view('admin.students.index', [
            'students' => $query->orderBy('name')->paginate(20)->withQueryString(),
            'courses'  => $this->accessibleCourses($actor)->get(),
            'trashed'  => $trashed,
        ]);
    }

    public function show(Request $request, User $student)
    {
        $actor = $request->user();
        $this->authorizeStudent($actor, $student);

        $enrolled = $student->enrolledCourses()->orderBy('title')->get();
        $mine = $actor->accessibleCourseIds();

        return view('admin.students.show', [
            'student'   => $student,
            'examResults' => $actor->allows('results.view') ? ExamAttempt::with(['exam', 'version'])->where('user_id', $student->id)->orderByDesc('id')->get() : collect(),
            'practice'  => PracticeStats::forStudent($student->id, StudentScope::chapterIds($student)),
            'enrolled'  => $enrolled,
            'available' => $this->accessibleCourses($actor)->whereNotIn('id', $enrolled->pluck('id')->all())->get(),
            'canRemove' => fn (Course $course) => $mine === null || in_array($course->id, $mine, true),
        ]);
    }

    public function status(Request $request, User $student)
    {
        $this->authorizeStudent($request->user(), $student);

        $data = $request->validate(['status' => ['required', Rule::in(['active', 'inactive', 'suspended'])]]);
        $before = $student->status;

        $student->status = $data['status'];
        $student->save();

        if ($student->status !== 'active') {
            $student->forgetSessions();
        }

        Activity::log('student.status_changed', $student->student_id . ': ' . $before . ' to ' . $student->status . '.', $student);

        return back()->with('success', 'Account is now ' . $student->status . '.');
    }

    public function password(Request $request, User $student)
    {
        $this->authorizeStudent($request->user(), $student);

        $data = $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $student->password = $data['password'];
        $student->save();
        $student->forgetSessions();

        Activity::log('student.password_reset', 'Reset the password of student ' . $student->student_id . '.', $student);
        \App\Support\Notify::to($student->id, 'account', 'Your password was changed', 'An administrator set a new password for your account.');

        return back()->with('success', 'Password changed. The student was signed out everywhere.');
    }

    // The Admin sets a student's phone number directly (it is shown as not verified until the student verifies it).
    public function phone(Request $request, User $student)
    {
        $this->authorizeStudent($request->user(), $student);

        $data = $request->validate(['phone' => ['required', 'string', 'max:30']]);
        $phone = Phone::normalize($data['phone']);

        if (!$phone) {
            return back()->withErrors(['phone' => 'Enter a valid Bangladesh mobile number, such as 01712345678 or +8801712345678.']);
        }

        if (User::withTrashed()->where('phone', $phone)->where('id', '!=', $student->id)->exists()) {
            return back()->withErrors(['phone' => 'This phone number belongs to another student account.']);
        }

        try {
            $student->forceFill(['phone' => $phone, 'phone_verified_at' => null])->save();
        } catch (QueryException $e) {
            return back()->withErrors(['phone' => 'This phone number belongs to another student account.']);
        }

        Activity::log('student.phone_changed', 'Set the phone number of student ' . $student->student_id . ' to ' . $phone . '.', $student);
        \App\Support\Notify::to($student->id, 'account', 'Your phone number was changed', 'An administrator set your phone number to ' . \App\Support\Phone::display($phone) . '. You can verify it on your account page.', route('student.account', [], false));

        return back()->with('success', 'Phone number saved.');
    }

    public function removeEmail(Request $request, User $student)
    {
        $this->authorizeStudent($request->user(), $student);

        $student->forceFill(['recovery_email' => null, 'recovery_email_verified_at' => null])->save();

        Activity::log('student.recovery_email_removed', 'Removed the recovery email of student ' . $student->student_id . '.', $student);
        \App\Support\Notify::to($student->id, 'account', 'Your recovery email was removed', 'An administrator removed the recovery email of your account.', route('student.account', [], false));

        return back()->with('success', 'Recovery email removed.');
    }

    public function enroll(Request $request, User $student)
    {
        $actor = $request->user();
        $this->authorizeStudent($actor, $student);

        $data = $request->validate(['course_id' => ['required', 'integer', Rule::exists('courses', 'id')]]);
        $course = Course::findOrFail($data['course_id']);

        abort_unless($actor->canAccessCourse($course->id), 403, 'You do not have access to this course.');

        $student->enrolledCourses()->syncWithoutDetaching([$course->id => ['enrolled_by' => $actor->id]]);

        Activity::log('course.student_enrolled', 'Student ' . $student->student_id . ' enrolled in "' . $course->title . '".', $course);
        \App\Support\Notify::to($student->id, 'course', 'You were added to a course', $course->title, route('student.course', $course, false));

        return back()->with('success', 'Course access added.');
    }

    public function unenroll(Request $request, User $student, Course $course)
    {
        $actor = $request->user();
        $this->authorizeStudent($actor, $student);

        abort_unless($actor->canAccessCourse($course->id), 403, 'You do not have access to this course.');

        $student->enrolledCourses()->detach($course->id);

        Activity::log('course.student_removed', 'Student ' . $student->student_id . ' removed from "' . $course->title . '".', $course);

        return back()->with('success', 'Course access removed. Past exam records are kept.');
    }

    // The account is hidden and signed out, but its records are kept, and it can be restored.
    public function destroy(Request $request, User $student)
    {
        $this->authorizeStudent($request->user(), $student);

        $label = $student->student_id ?: $student->email;
        $student->forgetSessions();
        $student->delete();

        Activity::log('student.deleted', 'Deleted student ' . $label . '.');

        return redirect()->route('admin.students.index')->with('success', 'Student deleted. Their records are kept and the account can be restored from the Deleted filter.');
    }

    public function restore(Request $request, int $studentId)
    {
        $student = User::studentsVisibleTo($request->user(), true)->whereKey($studentId)->firstOrFail();
        $student->restore();

        Activity::log('student.restored', 'Restored student ' . $student->student_id . '.', $student);

        return redirect()->route('admin.students.show', $student)->with('success', 'Student restored.');
    }
}