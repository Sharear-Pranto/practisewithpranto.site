<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Services\VerificationCodes;
use App\Support\Activity;
use App\Support\CourseStats;
use App\Support\PracticeStats;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class PortalController extends Controller
{
    // Shown right after registration (and to old accounts after their first sign-in): the Student ID to save.
    public function welcome(Request $request)
    {
        return view('student.welcome', ['student' => $request->user()]);
    }

    public function dashboard(Request $request)
    {
        $student = $request->user();

        $all = $student->enrolledCourses()
            ->where('courses.is_active', true)
            ->with('chapters')
            ->orderBy('courses.title')
            ->get();

        return view('student.dashboard', [
            'student'       => $student,
            'courses'       => $all->filter(fn ($c) => $c->isOpen())->values(),
            'lockedCourses' => $all->reject(fn ($c) => $c->isOpen())->values(),
            'practice'      => PracticeStats::forStudent($student->id),
        ]);
    }

    // A course the student is enrolled in: its subjects and chapters, with how many questions each has.
    public function course(Request $request, Course $course)
    {
        $enrolled = $request->user()->enrolledCourses()
            ->where('courses.id', $course->id)
            ->where('courses.is_active', true)
            ->exists();

        abort_unless($enrolled, 404);

        // an expired or not yet started course is closed here on the server, not just hidden in the menu
        if (!$course->isOpen()) {
            return response()->view('student.course-locked', ['course' => $course], 403);
        }

        // only the chapters of this course, as main chapters with their parts
        $sections = $course->chapters()->with('subject')->get()
            ->groupBy('subject_id')
            ->map(fn ($group) => [
                'subject' => $group->first()->subject,
                'groups'  => \App\Support\ChapterGroups::build($group),
            ])
            ->sortBy(fn ($s) => sprintf('%03d-%05d', $s['subject']->class_level, $s['subject']->id))
            ->values();

        return view('student.course', ['course' => $course, 'sections' => $sections]);
    }

    public function account(Request $request, VerificationCodes $codes)
    {
        $student = $request->user();

        return view('student.account', [
            'student'      => $student,
            'pendingPhone' => $codes->pending($student, 'phone'),
            'pendingEmail' => $codes->pending($student, 'email'),
        ]);
    }

    public function updateAccount(Request $request)
    {
        $student = $request->user();

        $data = $request->validate([
            'name'             => ['required', 'string', 'max:100'],
            'current_password' => ['required', 'current_password'],
            'new_password'     => ['nullable', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $student->name = $data['name'];

        $changed = !empty($data['new_password']);

        if ($changed) {
            $student->password = $data['new_password'];
        }

        $student->save();

        if ($changed) {
            $student->forgetSessions($request->session()->getId());
        }

        Activity::log('student.account_updated', 'Updated account details.', $student, ['password_changed' => $changed]);

        return redirect()->route('student.account')->with('success', 'Your account was updated.');
    }
}