<?php

namespace App\Support;

use App\Models\Chapter;
use App\Models\ExamAnswer;
use App\Models\ExamAttempt;
use App\Models\ExamQuestion;
use App\Models\ExamVersion;
use App\Services\ExamAttempts;

// The whole paper of one attempt, exactly as the student saw it (question order and option order),
// with the student's answers, the correct answers and the marks earned.
class ExamReview
{
    public static function build(ExamAttempt $attempt): array
    {
        $version = ExamVersion::findOrFail($attempt->exam_version_id);
        $rows = ExamQuestion::where('exam_version_id', $version->id)->get()->keyBy('id');
        $answers = ExamAnswer::where('attempt_id', $attempt->id)->pluck('selected_option', 'exam_question_id');
        $orders = (array) $attempt->option_orders;
        $items = [];

        foreach ((array) $attempt->question_order as $i => $questionId) {
            $row = $rows->get($questionId);

            if (!$row) {
                continue;
            }

            $order = $orders[$questionId] ?? 'ABCD';
            $options = [];

            foreach (['A', 'B', 'C', 'D'] as $position => $display) {
                $options[$display] = $row->{'option_' . strtolower($order[$position])};
            }

            $chosen = $answers[$questionId] ?? null;
            $status = $chosen === null ? 'unanswered' : ($chosen === $row->correct_option ? 'correct' : 'wrong');

            if ($status === 'correct') {
                $earned = (float) $row->marks;
            } elseif ($status === 'wrong' && $version->negative_marking) {
                $earned = -(float) $version->negative_value;
            } else {
                $earned = 0.0;
            }

            $items[] = [
                'number'        => $i + 1,
                'chapter_id'    => (int) $row->source_chapter_id,
                'group_context' => $row->group_context,
                'group_image'   => $row->group_image,
                'context'       => $row->context,
                'image'         => $row->image,
                'text'          => $row->question_text,
                'options'       => $options,
                'selected'      => $chosen === null ? null : ExamAttempts::displayLetter($order, $chosen),
                'correct'       => ExamAttempts::displayLetter($order, $row->correct_option),
                'status'        => $status,
                'earned'        => $earned,
                'marks'         => (float) $row->marks,
                'explanation'   => $row->explanation,
            ];
        }

        return $items;
    }

    // How the student did in each chapter of the exam, weakest first.
    public static function chapters(array $items): array
    {
        $ids = array_values(array_unique(array_filter(array_column($items, 'chapter_id'))));
        $names = Chapter::whereIn('id', $ids ?: [0])->pluck('name', 'id')->all();
        $rows = [];

        foreach ($items as $item) {
            $key = (int) $item['chapter_id'];

            $rows[$key] ??= [
                'name'       => $key ? ($names[$key] ?? 'Removed chapter') : 'Other',
                'total'      => 0,
                'correct'    => 0,
                'wrong'      => 0,
                'unanswered' => 0,
                'earned'     => 0.0,
                'possible'   => 0.0,
            ];

            $rows[$key]['total']++;
            $rows[$key][$item['status']]++;
            $rows[$key]['earned'] += $item['earned'];
            $rows[$key]['possible'] += $item['marks'];
        }

        foreach ($rows as &$row) {
            $row['accuracy'] = $row['total'] ? (int) round($row['correct'] / $row['total'] * 100) : 0;
        }

        unset($row);

        usort($rows, fn ($a, $b) => [$a['accuracy'], $a['name']] <=> [$b['accuracy'], $b['name']]);

        return $rows;
    }
}