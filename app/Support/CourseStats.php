<?php

namespace App\Support;

use App\Models\Question;
use Illuminate\Support\Collection;

class CourseStats
{
    // Number of questions per chapter: MCQ (single questions, not contexts), CQ and SQ.
    public static function forChapters(array $chapterIds): Collection
    {
        if (!$chapterIds) {
            return collect();
        }

        return Question::selectRaw("chapter_id,
                SUM(type = 'mcq' AND mcq_kind IN (1, 2)) AS mcq,
                SUM(type = 'cq') AS cq,
                SUM(type = 'sq') AS sq")
            ->whereIn('chapter_id', $chapterIds)
            ->groupBy('chapter_id')
            ->get()
            ->keyBy('chapter_id');
    }
}