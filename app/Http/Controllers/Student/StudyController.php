<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Support\PracticeStats;
use App\Support\StudentScope;
use Illuminate\Http\Request;

// The student's progress page. (MCQ practice has PracticeController, questions and answers have QaController.)
class StudyController extends Controller
{
    public function progress(Request $request)
    {
        $student = $request->user();

        return view('student.progress', [
            'stats' => PracticeStats::forStudent($student->id, StudentScope::chapterIds($student)),
        ]);
    }
}