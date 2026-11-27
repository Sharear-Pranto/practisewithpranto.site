<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Support\ChapterGroups;
use App\Support\StudentScope;
use Illuminate\Http\Request;

// Questions and answers: every question of the chosen course (and chapter) on one page.
class QaController extends Controller
{
    public function index(Request $request)
    {
        $student = $request->user();
        $courses = StudentScope::courses($student)->with('chapters.subject')->get();
        $course = $this->chooseCourse($request, $courses);

        $data = [
            'courses'        => $courses,
            'course'         => $course,
            'sections'       => [],
            'chapterOptions' => [],
            'jump'           => [],
            'partLabels'     => [],
            'token'          => '',
            'total'          => 0,
        ];

        if (!$course) {
            return view('student.questions', $data);
        }

        // the main chapters of the course, subject by subject
        $subjects = $course->chapters->groupBy('subject_id')->map(function ($group) {
            $subject = $group->first()->subject;

            return [
                'label'  => 'Class ' . $subject->class_level . ' - ' . $subject->name,
                'sort'   => sprintf('%03d-%05d', $subject->class_level, $subject->id),
                'groups' => ChapterGroups::build($group),
            ];
        })->sortBy('sort')->values()->all();

        // the chapter list: a main chapter offers "all parts" and then each part
        $chapterOptions = [];
        $partLabels = [];

        foreach ($subjects as $subject) {
            $options = [];

            foreach ($subject['groups'] as $group) {
                if ($group['multi']) {
                    $options[] = ['value' => 'g:' . $group['key'], 'label' => $group['title'] . ' (all parts)'];

                    foreach ($group['parts'] as $part) {
                        $options[] = ['value' => 'c:' . $part['id'], 'label' => "\u{00A0}\u{00A0}" . $part['name']];
                        $partLabels[$part['id']] = $part['label'];
                    }
                } else {
                    $options[] = ['value' => 'c:' . $group['parts'][0]['id'], 'label' => $group['title']];
                }
            }

            $chapterOptions[] = ['label' => $subject['label'], 'options' => $options];
        }

        // the chosen chapter: c:ID (one chapter), g:KEY (all parts of a main chapter) or nothing (the whole course)
        $allIds = $course->chapters->pluck('id')->map(fn ($id) => (int) $id)->all();
        $token = (string) $request->query('chapter', '');

        if ($token === '' && $request->filled('chapter_id')) {
            $token = 'c:' . (int) $request->query('chapter_id');
        }

        $ids = $allIds;
        $selected = '';

        if (preg_match('/^c:(\d+)$/', $token, $m) && in_array((int) $m[1], $allIds, true)) {
            $ids = [(int) $m[1]];
            $selected = $token;
        } elseif (preg_match('/^g:([A-Za-z0-9]+)$/', $token, $m)) {
            foreach ($subjects as $subject) {
                foreach ($subject['groups'] as $group) {
                    if ($group['multi'] && $group['key'] === $m[1]) {
                        $ids = ChapterGroups::ids($group);
                        $selected = $token;
                    }
                }
            }
        }

        // only chapters of a course that is open to the student right now
        $ids = array_values(array_intersect($ids, StudentScope::chapterIds($student, $course->id)));

        // a contextual question is shown once, with its linked questions inside it
        $questions = Question::with(['parts', 'linked'])
            ->whereNull('parent_id')
            ->where(function ($w) {
                $w->where('type', '!=', 'mcq')->orWhere('mcq_kind', '!=', 3)->orWhereHas('linked');
            })
            ->where(function ($w) use ($ids) {
                $w->whereIn('chapter_id', $ids ?: [0])
                    ->orWhereHas('linked', fn ($c) => $c->whereIn('chapter_id', $ids ?: [0]));
            })
            ->orderBy('id')
            ->get();

        $byChapter = $questions->groupBy('chapter_id');
        $placed = [];
        $sections = [];
        $jump = [];

        foreach ($subjects as $subject) {
            $groupsOut = [];

            foreach ($subject['groups'] as $group) {
                $list = [];

                foreach ($group['parts'] as $part) {
                    foreach ($byChapter->get($part['id'], collect()) as $q) {
                        $list[] = $q;
                        $placed[$q->id] = true;
                    }
                }

                if (!$list) {
                    continue;
                }

                $id = 'g-' . $group['key'];
                $groupsOut[] = ['id' => $id, 'title' => $group['title'], 'questions' => $list];
                $jump[] = ['id' => $id, 'title' => $group['title']];
            }

            if ($groupsOut) {
                $sections[] = ['label' => $subject['label'], 'groups' => $groupsOut];
            }
        }

        // a contextual question whose own chapter is not among the chosen ones, but one of its linked questions is
        $leftover = $questions->reject(fn ($q) => isset($placed[$q->id]))->values()->all();

        if ($leftover) {
            $sections[] = ['label' => 'Other', 'groups' => [['id' => 'g-other', 'title' => 'Other questions', 'questions' => $leftover]]];
            $jump[] = ['id' => 'g-other', 'title' => 'Other questions'];
        }

        $total = 0;

        foreach ($questions as $q) {
            $total += ($q->type === 'mcq' && (int) $q->mcq_kind === 3) ? max(1, $q->linked->count()) : 1;
        }

        return view('student.questions', [
            'courses'        => $courses,
            'course'         => $course,
            'sections'       => $sections,
            'chapterOptions' => $chapterOptions,
            'jump'           => $jump,
            'partLabels'     => $partLabels,
            'token'          => $selected,
            'total'          => $total,
        ]);
    }

    // The course asked for, or the course of the chapter asked for, otherwise the first one.
    private function chooseCourse(Request $request, $courses)
    {
        $courseId = $request->filled('course_id') ? (int) $request->query('course_id') : null;
        $course = $courseId ? $courses->firstWhere('id', $courseId) : null;

        if (!$course && $request->filled('chapter_id')) {
            $chapterId = (int) $request->query('chapter_id');
            $course = $courses->first(fn ($c) => $c->chapters->contains('id', $chapterId));
        }

        return $course ?: $courses->first();
    }
}