<?php

namespace App\Support;

class OptionOrder
{
    // A random order of the four options, like "CADB" (displayed A = original C, B = original A, ...).
    public static function permutation(): string
    {
        $letters = ['A', 'B', 'C', 'D'];
        shuffle($letters);

        return implode('', $letters);
    }

    public static function valid(?string $order): bool
    {
        if ($order === null || strlen($order) !== 4) {
            return false;
        }

        $letters = str_split($order);

        return count(array_unique($letters)) === 4 && empty(array_diff($letters, ['A', 'B', 'C', 'D']));
    }

    // The four options as they are shown: [displayed letter => ['text', 'correct', 'orig']].
    public static function arrange($question): array
    {
        $order = (string) ($question->option_order ?? '');
        $letters = self::valid($order) ? str_split($order) : ['A', 'B', 'C', 'D'];
        $out = [];

        foreach (['A', 'B', 'C', 'D'] as $i => $display) {
            $orig = $letters[$i];

            $out[$display] = [
                'text'    => $question->{'option_' . strtolower($orig)},
                'correct' => $question->correct_option === $orig,
                'orig'    => $orig,
            ];
        }

        return $out;
    }

    // The displayed letter of the correct option (null when the question has none).
    public static function correctLetter($question): ?string
    {
        foreach (self::arrange($question) as $letter => $option) {
            if ($option['correct']) {
                return $letter;
            }
        }

        return null;
    }
}