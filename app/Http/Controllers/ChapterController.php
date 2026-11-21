<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Question;
use App\Models\Subject;
use App\Support\CourseScope;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ChapterController extends Controller
{
    public function index()
    {
        $subjects = Subject::with(['chapters' => fn ($q) => $q->withCount('questions')->orderBy('id')])
            ->orderBy('class_level')
            ->orderBy('id')
            ->get();

        // live counts per chapter; contextual (Type 3) questions are contexts, not counted as questions
        $stats = Question::selectRaw("chapter_id,
                SUM(type = 'mcq' AND mcq_kind IN (1, 2)) AS mcq,
                SUM(type = 'mcq' AND mcq_kind = 3) AS ctx,
                SUM(type = 'cq') AS cq,
                SUM(type = 'sq') AS sq")
            ->groupBy('chapter_id')
            ->get()
            ->keyBy('chapter_id');

        $allowed = CourseScope::chapterIds(auth()->user());

        if ($allowed !== null) {
            foreach ($subjects as $subject) {
                $subject->setRelation('chapters', $subject->chapters->whereIn('id', $allowed)->values());
            }

            $subjects = $subjects->filter(fn ($s) => $s->chapters->isNotEmpty())->values();
        }

        return view('chapters.index', compact('subjects', 'stats'));
    }

    public function store(Request $request)
    {
        abort_if(CourseScope::isLimited(auth()->user()), 403, 'Chapters are assigned to courses by the Admin.');

        $data = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'name'       => [
                'required', 'string', 'max:150',
                Rule::unique('chapters', 'name')->where('subject_id', $request->input('subject_id')),
            ],
        ]);

        Chapter::create([
            'subject_id' => $data['subject_id'],
            'name'       => trim($data['name']),
        ]);

        return back()->with('success', 'Chapter added.');
    }

    public function update(Request $request, Chapter $chapter)
    {
        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:150',
                Rule::unique('chapters', 'name')->where('subject_id', $chapter->subject_id)->ignore($chapter->id),
            ],
        ]);

        $chapter->update(['name' => trim($data['name'])]);

        return back()->with('success', 'Chapter renamed.');
    }

    public function destroy(Request $request, Chapter $chapter)
    {
        $count = $chapter->questions()->count();
        $moveTo = null;

        if ($count > 0) {
            $data = $request->validate([
                'move_to' => [
                    'required',
                    'not_in:' . $chapter->id,
                    Rule::exists('chapters', 'id')->where('subject_id', $chapter->subject_id),
                ],
            ]);

            $moveTo = (int) $data['move_to'];
            abort_unless(CourseScope::canUseChapter(auth()->user(), $moveTo), 403, 'You can only move questions to chapters of your courses.');
        }

        $name = $chapter->name;

        DB::transaction(function () use ($chapter, $moveTo, $count) {
            if ($count > 0) {
                $chapter->questions()->update(['chapter_id' => $moveTo]);
            }

            $chapter->delete();
        });

        $message = 'Chapter "' . $name . '" deleted.';

        if ($count > 0) {
            $message .= ' ' . $count . ' question(s) moved to "' . Chapter::find($moveTo)->name . '".';
        }

        return back()->with('success', $message);
    }
}