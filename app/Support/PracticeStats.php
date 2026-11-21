<?php

namespace App\Support;

use App\Models\Chapter;
use App\Models\PracticeAnswer;

class PracticeStats
{
    // Totals and chapter-wise performance of one student's MCQ practice.
    // $courseChapterIds = the chapters of their courses (shown even before they have practised them).
    public static function forStudent(int $userId, ?array $courseChapterIds = null): array
    {
        $totals = PracticeAnswer::where('user_id', $userId)
            ->selectRaw('COUNT(*) AS total, COALESCE(SUM(is_correct), 0) AS correct, COUNT(DISTINCT question_id) AS uniq')
            ->first();

        $total = (int) $totals->total;
        $correct = (int) $totals->correct;

        $rows = PracticeAnswer::where('user_id', $userId)
            ->selectRaw('chapter_id, COUNT(*) AS attempts, COALESCE(SUM(is_correct), 0) AS correct')
            ->groupBy('chapter_id')
            ->get()
            ->keyBy(fn ($r) => (int) $r->chapter_id);

        $ids = array_values(array_unique(array_merge($courseChapterIds ?? [], $rows->keys()->all())));
        $chapters = Chapter::with('subject')->whereIn('id', $ids ?: [0])->get()->keyBy('id');

        $list = [];

        foreach ($ids as $id) {
            $row = $rows->get($id);
            $attempts = (int) ($row->attempts ?? 0);
            $right = (int) ($row->correct ?? 0);
            $chapter = $chapters->get($id);
            [$key, $label, $rank] = self::status($attempts, $right);

            $list[] = [
                'id'       => $id,
                'name'     => $chapter ? $chapter->name : 'Removed chapter',
                'subject'  => $chapter && $chapter->subject ? 'Class ' . $chapter->subject->class_level . ' - ' . $chapter->subject->name : '',
                'attempts' => $attempts,
                'correct'  => $right,
                'accuracy' => $attempts ? (int) round($right / $attempts * 100) : 0,
                'status'   => $key,
                'label'    => $label,
                'rank'     => $rank,
                'exists'   => (bool) $chapter,
            ];
        }

        usort($list, fn ($a, $b) => [$a['rank'], $a['accuracy'], $a['name']] <=> [$b['rank'], $b['accuracy'], $b['name']]);

        return [
            'total'    => $total,
            'correct'  => $correct,
            'wrong'    => $total - $correct,
            'accuracy' => $total ? (int) round($correct / $total * 100) : 0,
            'unique'   => (int) $totals->uniq,
            'chapters' => $list,
            'recent'   => PracticeAnswer::where('user_id', $userId)->orderByDesc('id')->limit(10)->get(),
        ];
    }

    // [key, label, sort rank: the chapters that need work come first]
    private static function status(int $attempts, int $correct): array
    {
        if ($attempts === 0) {
            return ['not-started', 'Not started', 2];
        }

        if ($attempts < 3) {
            return ['keep', 'Keep practicing', 1];
        }

        $accuracy = $correct / $attempts * 100;

        if ($accuracy < 60) {
            return ['needs', 'Needs more practice', 0];
        }

        return $accuracy < 80 ? ['improving', 'Improving', 3] : ['strong', 'Strong', 4];
    }
}