<?php

namespace App\Support;

use Illuminate\Support\Collection;

class PaperLayout
{
    // The saved option order of each question (if the paper was generated with shuffled options).
    public static function prepare(Collection $questions): void
    {
        foreach ($questions as $question) {
            $order = $question->pivot->option_order ?? null;

            if ($order) {
                $question->setAttribute('option_order', $order);
            }
        }
    }

    // Turns a paper's questions (in saved order) into numbered display items.
    // Questions that are currently linked to a Type 3 context are shown together under that context.
    public static function build(Collection $questions): array
    {
        self::prepare($questions);

        $items = [];
        $number = 1;
        $emitted = [];

        foreach ($questions as $question) {
            $parentId = $question->parent_id;

            if ($parentId === null || !$question->relationLoaded('parent') || !$question->parent) {
                $items[] = ['kind' => 'single', 'question' => $question, 'number' => $number++];
                continue;
            }

            if (isset($emitted[$parentId])) {
                continue;
            }

            $emitted[$parentId] = true;

            $children = $questions->where('parent_id', $parentId)->sortBy('link_position')->values();

            $items[] = ['kind' => 'group', 'context' => $question->parent, 'questions' => $children, 'first' => $number];
            $number += $children->count();
        }

        return $items;
    }

    // The same questions as one flat list, in the order they are printed.
    public static function ordered(Collection $questions): Collection
    {
        $out = collect();

        foreach (self::build($questions) as $item) {
            if ($item['kind'] === 'group') {
                foreach ($item['questions'] as $q) {
                    $out->push($q);
                }
            } else {
                $out->push($item['question']);
            }
        }

        return $out->values();
    }

    // All texts of some questions (used to convert every equation in one go).
    public static function texts(iterable $questions): array
    {
        $texts = [];

        foreach ($questions as $question) {
            foreach (['context', 'question_text', 'option_a', 'option_b', 'option_c', 'option_d', 'answer_text'] as $field) {
                if ($question->{$field}) {
                    $texts[] = $question->{$field};
                }
            }

            if ($question->type === 'cq') {
                foreach ($question->parts as $part) {
                    $texts[] = $part->part_text;
                }
            }
        }

        return $texts;
    }

    public static function textsFromItems(array $items): array
    {
        $texts = [];

        foreach ($items as $item) {
            if ($item['kind'] === 'group') {
                if ($item['context']->context) {
                    $texts[] = $item['context']->context;
                }

                $texts = array_merge($texts, self::texts($item['questions']));
            } else {
                $texts = array_merge($texts, self::texts([$item['question']]));
            }
        }

        return $texts;
    }
}