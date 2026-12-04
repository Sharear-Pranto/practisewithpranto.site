<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Course;
use App\Models\Exam;
use App\Models\GeneratedPaper;
use App\Models\Question;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $cards = [];

        if ($user->allowsAny(['moderators.add', 'moderators.remove'])) {
            $cards['Moderators'] = User::where('role', User::ROLE_MODERATOR)->count();
        }

        if ($user->allowsAny(['students.manage'])) {
            $cards['Students'] = User::where('role', User::ROLE_STUDENT)->count();
        }

        $cards['Courses'] = Course::count();
        $cards['Examinations'] = Exam::count();
        $cards['Ongoing exams'] = Exam::ongoingCount();
        $cards['Upcoming exams'] = Exam::upcomingCount();
        $cards['Subjects'] = Subject::count();
        $cards['Questions'] = Question::where(fn ($q) => $q->where('type', '!=', 'mcq')->orWhereIn('mcq_kind', [1, 2]))->count();
        $cards['Papers generated'] = GeneratedPaper::count();

        $links = array_values(array_filter([
            ['Generate a paper', url('/paper'), ['papers.generate']],
            ['Paper history', url('/history'), ['history.view']],
            ['Question bank', url('/questions'), ['questions.manage', 'questions.delete', 'papers.generate']],
            ['Chapters', url('/chapters'), ['chapters.manage', 'chapters.delete']],
            ['Moderators', route('admin.moderators.index'), ['moderators.add', 'moderators.remove']],
            ['Courses', route('admin.courses.index'), ['courses.manage']],
            ['Examinations', route('admin.exams.index'), ['exams.create', 'exams.publish', 'exams.delete']],
            ['Results', route('admin.results.index'), ['results.view']],
            ['Activity log', route('admin.logs.index'), ['logs.view']],
            ['Comments', route('admin.comments.index'), ['comments.manage']],
            ['Students', route('admin.students.index'), ['students.manage']],
            ['My account', route('admin.account'), []],
        ], fn ($link) => $link[2] === [] || $user->allowsAny($link[2])));

        $courseIds = $user->accessibleCourseIds();
        $courses = $courseIds === null ? null : Course::whereIn('id', $courseIds)->orderBy('title')->get();

        $recent = $user->allows('logs.view')
            ? ActivityLog::orderByDesc('id')->limit(10)->get()
            : collect();

        return view('admin.dashboard', compact('user', 'cards', 'links', 'courses', 'recent'));
    }
}