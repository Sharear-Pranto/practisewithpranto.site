<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Subject;
use App\Models\User;
use App\Support\Activity;
use App\Support\CourseStats;
use App\Support\StudentLookup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    // The courses this person may see: all of them, or only the ones they are assigned to.
    private function visible(User $actor)
    {
        $query = Course::query();
        $ids = $actor->accessibleCourseIds();

        if ($ids !== null) {
            $query->whereIn('id', $ids);
        }

        return $query;
    }

    private function authorizeCourse(User $actor, Course $course): void
    {
        abort_unless($actor->canAccessCourse($course->id), 403, 'You do not have access to this course.');
    }

    private function formData(?Course $course): array
    {
        return [
            'course'           => $course,
            'subjects'         => Subject::with('chapters')->orderBy('class_level')->orderBy('id')->get(),
            'moderators'       => User::where('role', User::ROLE_MODERATOR)->orderBy('name')->get(),
            'chosenChapters'   => $course ? $course->chapters()->pluck('chapters.id')->all() : [],
            'chosenModerators' => $course ? $course->moderators()->pluck('users.id')->all() : [],
        ];
    }

    private function rules(): array
    {
        return [
            'title'           => ['required', 'string', 'max:150'],
            'description'     => ['nullable', 'string', 'max:2000'],
            'is_active'       => ['nullable', 'boolean'],
            'expiry_enabled' => ['nullable', 'boolean'],
            'starts_at'      => ['nullable', 'date'],
            'ends_at'        => ['nullable', 'date'],
            'chapter_ids'     => ['nullable', 'array'],
            'chapter_ids.*'   => ['integer', Rule::exists('chapters', 'id')],
            'moderator_ids'   => ['nullable', 'array'],
            'moderator_ids.*' => ['integer', Rule::exists('users', 'id')->where('role', User::ROLE_MODERATOR)->whereNull('deleted_at')],
        ];
    }

    // The time limit of a course. The start defaults to now; an enabled limit needs an end after the start.
    private function expiryFields(array $data): array
    {
        $enabled = !empty($data['expiry_enabled']);
        $zone = config('display.timezone', 'Asia/Dhaka');
        $starts = !empty($data['starts_at']) ? \Carbon\Carbon::parse($data['starts_at'], $zone)->utc() : null;
        $ends = !empty($data['ends_at']) ? \Carbon\Carbon::parse($data['ends_at'], $zone)->utc() : null;

        if ($enabled) {
            if (!$ends) {
                throw \Illuminate\Validation\ValidationException::withMessages(['ends_at' => 'Set the date and time when the course ends.']);
            }

            $starts ??= now();

            if ($ends->lte($starts)) {
                throw \Illuminate\Validation\ValidationException::withMessages(['ends_at' => 'The end must be after the start.']);
            }
        }

        return ['expiry_enabled' => $enabled, 'starts_at' => $starts, 'ends_at' => $ends];
    }

    public function index(Request $request)
    {
        $courses = $this->visible($request->user())
            ->withCount(['students', 'chapters', 'moderators'])
            ->orderBy('title')
            ->get();

        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('admin.courses.form', $this->formData(null));
    }

    public function store(Request $request)
    {
        $actor = $request->user();
        $data = $request->validate($this->rules());

        $course = DB::transaction(function () use ($actor, $data) {
            $course = Course::create([
                'title'       => $data['title'],
                'description' => $data['description'] ?? null,
                'is_active'   => !empty($data['is_active']),
                ...$this->expiryFields($data),
                'created_by'  => $actor->id,
            ]);

            $course->chapters()->sync(array_map('intval', (array) ($data['chapter_ids'] ?? [])));

            if ($actor->allows('admin.full')) {
                $course->moderators()->sync(array_map('intval', (array) ($data['moderator_ids'] ?? [])));
            } elseif ($actor->isModerator() && $actor->restrict_courses) {
                // a course-limited moderator keeps access to the course they just created
                $actor->courses()->syncWithoutDetaching([$course->id]);
            }

            return $course;
        });

        Activity::log('course.created', 'Created course "' . $course->title . '".', $course);

        return redirect()->route('admin.courses.show', $course)->with('success', 'Course created.');
    }

    public function show(Request $request, Course $course)
    {
        $this->authorizeCourse($request->user(), $course);

        $chapters = $course->chapters()->with('subject')->get()
            ->sortBy(fn ($c) => sprintf('%03d-%05d-%05d', $c->subject->class_level, $c->subject_id, $c->id))
            ->values();

        return view('admin.courses.show', [
            'course'     => $course,
            'grouped'    => $chapters->groupBy('subject_id'),
            'stats'      => CourseStats::forChapters($chapters->pluck('id')->all()),
            'students'   => $course->students()->orderBy('name')->get(),
            'moderators' => $course->moderators()->orderBy('name')->get(),
        ]);
    }

    public function edit(Request $request, Course $course)
    {
        $this->authorizeCourse($request->user(), $course);

        return view('admin.courses.form', $this->formData($course));
    }

    public function update(Request $request, Course $course)
    {
        $actor = $request->user();
        $this->authorizeCourse($actor, $course);
        $data = $request->validate($this->rules());

        DB::transaction(function () use ($actor, $course, $data) {
            $course->update([
                'title'       => $data['title'],
                'description' => $data['description'] ?? null,
                'is_active'   => !empty($data['is_active']),
                ...$this->expiryFields($data),
            ]);

            $course->chapters()->sync(array_map('intval', (array) ($data['chapter_ids'] ?? [])));

            if ($actor->allows('admin.full')) {
                $course->moderators()->sync(array_map('intval', (array) ($data['moderator_ids'] ?? [])));
            }
        });

        Activity::log('course.updated', 'Updated course "' . $course->title . '".', $course);

        return redirect()->route('admin.courses.show', $course)->with('success', 'Course updated.');
    }

    public function destroy(Request $request, Course $course)
    {
        $this->authorizeCourse($request->user(), $course);

        $title = $course->title;
        if (\App\Models\Exam::where('course_id', $course->id)->exists()) {
            return back()->withErrors(['course' => 'This course has examinations, so it cannot be deleted. Cancel and delete the examinations first (examinations with student results can never be deleted).']);
        }

        $course->delete();

        Activity::log('course.deleted', 'Deleted course "' . $title . '".');

        return redirect()->route('admin.courses.index')->with('success', 'Course deleted. Students are kept; only their enrolment in it was removed.');
    }

    // Enrols a registered student, found by email.
    public function enroll(Request $request, Course $course)
    {
        $actor = $request->user();
        $this->authorizeCourse($actor, $course);

        $data = $request->validate(['student' => ['required', 'string', 'max:255']]);
        $student = StudentLookup::find($data['student'], $actor);

        if (!$student) {
            return back()->withInput()->withErrors(['student' => 'No student with that Student ID or phone number was found.']);
        }

        $course->students()->syncWithoutDetaching([$student->id => ['enrolled_by' => $actor->id]]);

        Activity::log('course.student_enrolled', 'Student ' . $student->student_id . ' enrolled in "' . $course->title . '".', $course);
        \App\Support\Notify::to($student->id, 'course', 'You were added to a course', $course->title, route('student.course', $course, false));

        return back()->with('success', $student->name . ' now has access to this course.');
    }
    public function unenroll(Request $request, Course $course, User $student)
    {
        $this->authorizeCourse($request->user(), $course);

        $course->students()->detach($student->id);

        Activity::log('course.student_removed', $student->email . ' removed from "' . $course->title . '".', $course);

        return back()->with('success', 'Course access removed. Past exam records are kept.');
    }
}