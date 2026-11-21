<?php

namespace App\Services;

use App\Models\Question;
use Illuminate\Support\Collection;

class PaperSelector
{
    // How many questions each MCQ type gets for a paper of $n questions (percentages add up to 100).
    public static function targets(int $n, array $percent): array
    {
        $raw = [];
        $base = [];

        foreach ([1, 2, 3] as $k) {
            $raw[$k] = $n * ($percent[$k] ?? 0) / 100;
            $base[$k] = (int) floor($raw[$k]);
        }

        $left = $n - array_sum($base);
        $order = [1, 2, 3];
        usort($order, fn ($a, $b) => ($raw[$b] - $base[$b]) <=> ($raw[$a] - $base[$a]));

        for ($i = 0; $i < $left; $i++) {
            $base[$order[$i % 3]]++;
        }

        return $base;
    }

    public static function mcq(int $subjectId, array $chapterIds, int $count, array $percent): array
    {
        $targets = self::targets($count, $percent);

        $base = fn () => Question::where('type', 'mcq')
            ->where('subject_id', $subjectId)
            ->whereIn('chapter_id', $chapterIds);

        $pool1 = $percent[1] <= 0 ? collect() : $base()->where('mcq_kind', 1)->whereNull('parent_id')->get()->shuffle()->values();
        $pool2 = $percent[2] <= 0 ? collect() : $base()->where('mcq_kind', 2)->whereNull('parent_id')->get()->shuffle()->values();
        $groups = $percent[3] <= 0 ? collect() : $base()->where('mcq_kind', 3)->whereHas('linked')->with('linked')->get()->shuffle()->values();

        // 1. Type 3: whole contexts, as close to the planned number of questions as possible
        $picked = [];
        $skipped = [];
        $current = 0;

        foreach ($groups as $g) {
            $size = $g->linked->count();

            if ($current < $targets[3] && $current + $size <= $targets[3]) {
                $picked[] = $g;
                $current += $size;
            } else {
                $skipped[] = $g;
            }
        }

        if ($current < $targets[3] && $skipped) {
            $best = null;
            $bestDiff = abs($targets[3] - $current);

            foreach ($skipped as $i => $g) {
                $new = $current + $g->linked->count();

                if ($new <= $count && abs($new - $targets[3]) < $bestDiff) {
                    $best = $i;
                    $bestDiff = abs($new - $targets[3]);
                }
            }

            if ($best !== null) {
                $picked[] = $skipped[$best];
                $current += $skipped[$best]->linked->count();
                unset($skipped[$best]);
                $skipped = array_values($skipped);
            }
        }

        // 2. Type 1 and Type 2 share what is left, by their percentages
        $remaining = $count - $current;
        $w1 = max(0, (int) $percent[1]);
        $w2 = max(0, (int) $percent[2]);

        if ($w1 + $w2 === 0) {
            $w1 = $w2 = 1;
        }

        $d1 = (int) round($remaining * $w1 / ($w1 + $w2));
        $d2 = $remaining - $d1;
        $a1 = $pool1->count();
        $a2 = $pool2->count();

        $x1 = min($a1, $d1);
        $x2 = min($a2, $d2);
        $left = $remaining - $x1 - $x2;

        if ($left > 0) {
            $extra = min($a1 - $x1, $left);
            $x1 += $extra;
            $left -= $extra;
        }

        if ($left > 0) {
            $extra = min($a2 - $x2, $left);
            $x2 += $extra;
            $left -= $extra;
        }

        // 3. Still short? Add more whole contexts that fit.
        if ($left > 0) {
            foreach ($skipped as $g) {
                $size = $g->linked->count();

                if ($size <= $left) {
                    $picked[] = $g;
                    $current += $size;
                    $left -= $size;
                }
            }
        }

        // 4. Build the items in print order: Type 1, Type 2, then the Type 3 groups
        $items = [];
        $tokens = [];
        $number = 1;

        foreach ($pool1->take($x1) as $q) {
            $items[] = ['kind' => 'single', 'question' => $q, 'number' => $number++];
            $tokens[] = 'q:' . $q->id;
        }

        foreach ($pool2->take($x2) as $q) {
            $items[] = ['kind' => 'single', 'question' => $q, 'number' => $number++];
            $tokens[] = 'q:' . $q->id;
        }

        foreach ($picked as $g) {
            $children = $g->linked->values();
            $items[] = ['kind' => 'group', 'context' => $g, 'questions' => $children, 'first' => $number];
            $number += $children->count();
            $tokens[] = 'g:' . $g->id;
        }

        $total = $x1 + $x2 + $current;
        $final = [1 => $x1, 2 => $x2, 3 => $current];
        $names = [1 => 'Type 1', 2 => 'Type 2', 3 => 'Type 3'];
        $notes = [];

        foreach ([1, 2] as $k) {
            if ($final[$k] < $targets[$k]) {
                $notes[] = $names[$k] . ': only ' . $final[$k] . ' of the planned ' . $targets[$k] . ' questions are available in the chosen chapters, so the rest was taken from the other types.';
            } elseif ($final[$k] > $targets[$k]) {
                $notes[] = $names[$k] . ': increased from ' . $targets[$k] . ' to ' . $final[$k] . ' to make up for a shortage in another type.';
            }
        }

        if ($final[3] !== $targets[3]) {
            $notes[] = 'Type 3: contexts are never split, so ' . $final[3] . ' question(s) from ' . count($picked) . ' context(s) were selected (planned ' . $targets[3] . ').';
        }

        if ($total < $count) {
            $notes[] = 'Only ' . $total . ' of ' . $count . ' questions are available in the chosen chapters.';
        }

        $rows = [
            ['label' => 'Type 1 - Regular', 'percent' => $percent[1], 'planned' => $targets[1], 'selected' => $x1, 'note' => ''],
            ['label' => 'Type 2 - Multiple-Completion', 'percent' => $percent[2], 'planned' => $targets[2], 'selected' => $x2, 'note' => ''],
            ['label' => 'Type 3 - Contextual-Based', 'percent' => $percent[3], 'planned' => $targets[3], 'selected' => $current, 'note' => count($picked) . ' context(s)'],
        ];

        return compact('items', 'tokens', 'rows', 'notes', 'total') + ['groups' => count($picked)];
    }

    public static function simple(string $type, int $subjectId, array $chapterIds, int $count): array
    {
        $questions = Question::with('parts')
            ->where('type', $type)
            ->where('subject_id', $subjectId)
            ->whereIn('chapter_id', $chapterIds)
            ->inRandomOrder()
            ->limit($count)
            ->get();

        $items = [];
        $tokens = [];

        foreach ($questions->values() as $i => $q) {
            $items[] = ['kind' => 'single', 'question' => $q, 'number' => $i + 1];
            $tokens[] = 'q:' . $q->id;
        }

        $label = strtoupper($type);
        $total = $questions->count();
        $notes = $total < $count ? ['Only ' . $total . ' of ' . $count . ' ' . $label . ' questions are available in the chosen chapters.'] : [];
        $rows = [['label' => $label, 'percent' => null, 'planned' => $count, 'selected' => $total, 'note' => '']];

        return compact('items', 'tokens', 'rows', 'notes', 'total') + ['groups' => 0];
    }

    public static function cq(int $subjectId, array $chapterIds, int $count): array
    {
        $questions = Question::with('parts')
            ->where('type', 'cq')
            ->where('subject_id', $subjectId)
            ->whereIn('chapter_id', $chapterIds)
            ->inRandomOrder()
            ->limit($count)
            ->get();

        $items = [];
        $tokens = [];

        foreach ($questions->values() as $i => $q) {
            $items[] = ['kind' => 'single', 'question' => $q, 'number' => $i + 1];
            $tokens[] = 'q:' . $q->id;
        }

        $total = $questions->count();
        $notes = $total < $count ? ['Only ' . $total . ' of ' . $count . ' CQs are available in the chosen chapters.'] : [];
        $rows = [['label' => 'CQ', 'percent' => null, 'planned' => $count, 'selected' => $total, 'note' => '']];

        return compact('items', 'tokens', 'rows', 'notes', 'total') + ['groups' => 0];
    }

    // Rebuilds the question list from the reviewed selection, always keeping contexts together with their questions.
    public static function expand(string $type, int $subjectId, array $tokens): Collection
    {
        $out = collect();
        $seen = [];

        foreach ($tokens as $token) {
            [$kind, $id] = array_pad(explode(':', (string) $token, 2), 2, null);
            $id = (int) $id;

            if ($kind === 'q') {
                $query = Question::where('id', $id)
                    ->where('type', $type)
                    ->where('subject_id', $subjectId)
                    ->whereNull('parent_id');

                if ($type === 'mcq') {
                    $query->whereIn('mcq_kind', [1, 2]);
                }

                $q = $query->first();

                if ($q && !isset($seen[$q->id])) {
                    $seen[$q->id] = true;
                    $out->push($q);
                }
            } elseif ($kind === 'g' && $type === 'mcq') {
                $g = Question::where('id', $id)
                    ->where('type', 'mcq')
                    ->where('mcq_kind', 3)
                    ->where('subject_id', $subjectId)
                    ->first();

                if ($g) {
                    foreach ($g->linked as $child) {
                        if (!isset($seen[$child->id])) {
                            $seen[$child->id] = true;
                            $out->push($child);
                        }
                    }
                }
            }
        }

        return $out;
    }
}