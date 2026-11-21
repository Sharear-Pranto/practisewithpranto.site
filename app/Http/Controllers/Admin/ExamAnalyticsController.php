<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamQuestion;
use App\Services\ExamAttempts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExamAnalyticsController extends Controller
{
    public function show(Request $request, Exam $exam)
    {
        abort_unless($request->user()->canAccessCourse((int) $exam->course_id), 403, 'You do not have access to this course.');

        ExamAttempts::finalizeOverdue();

        $exam->load(['course', 'subject']);

        $versions = $exam->versions()->get();
        $counts = ExamAttempt::where('exam_id', $exam->id)->where('status', 'submitted')
            ->selectRaw('exam_version_id, COUNT(*) AS n')->groupBy('exam_version_id')->pluck('n', 'exam_version_id');

        // the version asked for, otherwise the latest one that students have submitted
        $version = $versions->firstWhere('id', (int) $request->query('version'))
            ?? $versions->first(fn ($v) => (int) ($counts[$v->id] ?? 0) > 0)
            ?? $versions->first();

        $data = ['exam' => $exam, 'versions' => $versions, 'counts' => $counts, 'version' => $version, 'empty' => false, 'n' => 0];

        if (!$version) {
            $data['empty'] = true;

            return view('admin.exams.analytics', $data);
        }

        $attempts = ExamAttempt::with('student')
            ->where('exam_version_id', $version->id)->where('status', 'submitted')
            ->orderByDesc('score')->orderBy('submitted_at')->orderBy('id')
            ->get();

        $n = $attempts->count();
        $total = (float) $version->total_marks;

        $data += [
            'inProgress' => ExamAttempt::where('exam_version_id', $version->id)->where('status', 'in_progress')->count(),
            'enrolled'   => DB::table('course_student')->where('course_id', $exam->course_id)->count(),
            'summary'    => null,
            'bands'      => [],
            'maxBand'    => 1,
            'top'        => [],
            'chapters'   => [],
            'questions'  => [],
            'hardest'    => $request->query('sort') === 'hardest',
        ];
        $data['n'] = $n;

        if ($n === 0) {
            return view('admin.exams.analytics', $data);
        }

        // ---- marks ----
        $scores = $attempts->map(fn ($a) => (float) $a->score)->values();
        $sorted = $scores->sort()->values();
        $median = $n % 2 ? $sorted[intdiv($n, 2)] : ($sorted[$n / 2 - 1] + $sorted[$n / 2]) / 2;

        $data['summary'] = [
            'avg'    => round($scores->avg(), 2),
            'avgp'   => $total ? round($scores->avg() / $total * 100, 1) : 0,
            'median' => round($median, 2),
            'medp'   => $total ? round($median / $total * 100, 1) : 0,
            'hi'     => $scores->max(),
            'hip'    => $total ? round($scores->max() / $total * 100, 1) : 0,
            'lo'     => $scores->min(),
            'lop'    => $total ? round($scores->min() / $total * 100, 1) : 0,
            'total'  => $total,
        ];

        // ---- distribution in 10% bands ----
        $bandCounts = array_fill(0, 10, 0);
        $negative = 0;

        foreach ($scores as $score) {
            $percent = $total ? $score / $total * 100 : 0;

            if ($percent < 0) {
                $negative++;
                continue;
            }

            $bandCounts[min(9, (int) floor($percent / 10))]++;
        }

        $bands = [];

        if ($negative) {
            $bands[] = ['label' => 'Below 0%', 'count' => $negative];
        }

        for ($i = 0; $i < 10; $i++) {
            $bands[] = [
                'label' => $i === 9 ? '90% to 100%' : ($i * 10) . '% to under ' . (($i + 1) * 10) . '%',
                'count' => $bandCounts[$i],
            ];
        }

        $data['bands'] = $bands;
        $data['maxBand'] = max(1, max(array_column($bands, 'count')));

        // ---- the top ten (equal marks share a rank) ----
        $top = [];
        $position = 0;
        $rank = 0;
        $previous = null;

        foreach ($attempts as $attempt) {
            $position++;

            if ($position > 10) {
                break;
            }

            if ($previous === null || (float) $attempt->score !== $previous) {
                $rank = $position;
                $previous = (float) $attempt->score;
            }

            $top[] = ['rank' => $rank, 'attempt' => $attempt];
        }

        $data['top'] = $top;

        // ---- question-wise and chapter-wise ----
        $questions = ExamQuestion::where('exam_version_id', $version->id)->orderBy('position')->get();

        $answered = DB::table('exam_answers')
            ->join('exam_attempts', 'exam_attempts.id', '=', 'exam_answers.attempt_id')
            ->where('exam_attempts.exam_version_id', $version->id)
            ->where('exam_attempts.status', 'submitted')
            ->groupBy('exam_answers.exam_question_id', 'exam_answers.selected_option')
            ->get(['exam_answers.exam_question_id', 'exam_answers.selected_option', DB::raw('COUNT(*) AS n')])
            ->groupBy('exam_question_id');

        $chapterIds = $questions->pluck('source_chapter_id')->filter()->unique()->values()->all();
        $chapterNames = Chapter::whereIn('id', $chapterIds ?: [0])->pluck('name', 'id')->all();

        $rows = [];
        $chapterTotals = [];

        foreach ($questions as $question) {
            $option = ($answered->get($question->id) ?? collect())->pluck('n', 'selected_option')->all();
            $choices = [
                'A' => (int) ($option['A'] ?? 0),
                'B' => (int) ($option['B'] ?? 0),
                'C' => (int) ($option['C'] ?? 0),
                'D' => (int) ($option['D'] ?? 0),
            ];

            $given = array_sum($choices);
            $correct = $choices[$question->correct_option] ?? 0;
            $wrong = $given - $correct;
            $blank = max(0, $n - $given);

            $rows[] = [
                'number'  => $question->position,
                'id'      => $question->source_question_id,
                'group'   => (bool) $question->group_context,
                'text'    => $question->question_text,
                'chapter' => $question->source_chapter_id ? ($chapterNames[$question->source_chapter_id] ?? 'Removed chapter') : 'Other',
                'choices' => $choices,
                'right'   => $question->correct_option,
                'correct' => $correct,
                'wrong'   => $wrong,
                'blank'   => $blank,
                'pct'     => (int) round($correct / $n * 100),
            ];

            $key = (int) $question->source_chapter_id;
            $chapterTotals[$key] ??= [
                'name'      => $key ? ($chapterNames[$key] ?? 'Removed chapter') : 'Other',
                'questions' => 0, 'correct' => 0, 'wrong' => 0, 'blank' => 0,
            ];
            $chapterTotals[$key]['questions']++;
            $chapterTotals[$key]['correct'] += $correct;
            $chapterTotals[$key]['wrong'] += $wrong;
            $chapterTotals[$key]['blank'] += $blank;
        }

        $chapters = [];

        foreach ($chapterTotals as $row) {
            $slots = max(1, $row['questions'] * $n);
            $row['correct_pct'] = (int) round($row['correct'] / $slots * 100);
            $row['wrong_pct'] = (int) round($row['wrong'] / $slots * 100);
            $row['blank_pct'] = max(0, 100 - $row['correct_pct'] - $row['wrong_pct']);
            $chapters[] = $row;
        }

        usort($chapters, fn ($a, $b) => [$a['correct_pct'], $a['name']] <=> [$b['correct_pct'], $b['name']]);

        if ($data['hardest']) {
            usort($rows, fn ($a, $b) => [$a['pct'], $a['number']] <=> [$b['pct'], $b['number']]);
        }

        $data['chapters'] = $chapters;
        $data['questions'] = $rows;

        return view('admin.exams.analytics', $data);
    }
}