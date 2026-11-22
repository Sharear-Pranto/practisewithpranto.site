<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Activity;
use App\Support\StudentSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SessionController extends Controller
{
    public function index(Request $request)
    {
        $students = User::studentsVisibleTo($request->user())
            ->whereNotNull('active_session_id')
            ->where('active_session_id', '!=', StudentSession::REVOKED)
            ->orderByDesc('session_started_at')
            ->paginate(30);

        $activity = [];

        // the time of the last click is only known when sessions are kept in the database
        if (config('session.driver') === 'database' && $students->count()) {
            $activity = DB::table(config('session.table', 'sessions'))
                ->whereIn('id', $students->pluck('active_session_id')->all())
                ->pluck('last_activity', 'id')
                ->all();
        }

        return view('admin.sessions.index', compact('students', 'activity'));
    }

    public function end(Request $request, int $studentId)
    {
        $student = User::studentsVisibleTo($request->user())->findOrFail($studentId);

        StudentSession::revoke($student);

        Activity::log('student.session_ended', 'Signed out student ' . $student->student_id . '.', $student);

        return back()->with('success', $student->name . ' was signed out. They must sign in again.');
    }
}