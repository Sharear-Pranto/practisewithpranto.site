<?php

namespace App\Support;

class OptionLayout
{
    // Width (in em) of the text area of one section at the font size used for the paper.
    private const SECTION_EM = [
        'landscape' => [2 => 31.4, 1 => 65.5],
        'portrait'  => [2 => 23.5, 1 => 49.5],
    ];

    private const LABEL_EM = 1.7;  // the "(ক) " label in front of an option
    private const GAP_EM = 0.7;    // space between two options
    private const SAFETY = 0.88;   // stay a little below the real limit

    public static function modeFor(string $orientation, array $options, int $cols = 2): string
    {
        return self::mode($options, $orientation, $cols);
    }

    // 'row'  = all four options on one line (four equal columns)
    // 'grid' = two rows: (ক) (খ) / (গ) (ঘ)
    // 'list' = one option per line (only when even two per row would not fit)
    public static function mode(array $options, string $orientation = 'landscape', int $cols = 2): string
    {
        foreach ($options as $option) {
            if (str_contains((string) $option, "\n")) {
                return 'list';
            }
        }

        $cols = $cols === 1 ? 1 : 2;
        $section = (self::SECTION_EM[$orientation] ?? self::SECTION_EM['landscape'])[$cols] - 0.7;

        $rowLimit = (($section - 3 * self::GAP_EM) / 4 - self::LABEL_EM) * self::SAFETY;
        $gridLimit = (($section - self::GAP_EM) / 2 - self::LABEL_EM) * self::SAFETY;

        $longest = max(array_map(fn ($o) => self::textWidth((string) $o), $options));

        if ($longest <= $rowLimit) {
            return 'row';
        }

        if ($longest <= $gridLimit) {
            return 'grid';
        }

        return 'list';
    }

    // Estimated width of a text in em (1 em = the font size).
    public static function textWidth(string $text): float
    {
        // a fraction: numerator and denominator are both counted (a safe overestimate)
        $text = preg_replace('/\\\\d?frac\b/', '', $text);
        $text = preg_replace('/\\\\(?:log|ln|sin|cos|tan|cot|sec|csc|lim|max|min)\b/', 'xxx', $text);
        $text = preg_replace('/\\\\[a-zA-Z]+/', 'x', $text);
        $text = str_replace(['$', '{', '}', '^', '_', '\\'], '', $text);

        $width = 0.0;

        foreach (mb_str_split(trim((string) $text)) as $char) {
            $width += self::charWidth($char);
        }

        return $width;
    }

    // Kept for older code: a rough character count.
    public static function visibleLength(string $text): int
    {
        return (int) round(self::textWidth($text) / 0.5);
    }

    private static function charWidth(string $char): float
    {
        $cp = mb_ord($char, 'UTF-8');

        if ($cp >= 0x0980 && $cp <= 0x09FF) {
            if ($cp >= 0x09E6 && $cp <= 0x09EF) {
                return 0.62;                                   // Bangla digits
            }

            if ($cp === 0x09CD || $cp === 0x09BC) {
                return 0.0;                                    // hasanta (joins letters), nukta
            }

            if (($cp >= 0x09BE && $cp <= 0x09CC) || ($cp >= 0x0981 && $cp <= 0x0983)) {
                return 0.3;                                    // vowel signs, anusvara, visarga
            }

            return 0.8;                                        // letters
        }

        if ($char === ' ') {
            return 0.28;
        }

        if ($cp >= 0x30 && $cp <= 0x39) {
            return 0.56;
        }

        if ($cp >= 0x41 && $cp <= 0x5A) {
            return 0.68;
        }

        if ($cp >= 0x61 && $cp <= 0x7A) {
            return 0.5;
        }

        if (in_array($char, ['.', ',', ';', ':', "'", '!', '|'], true)) {
            return 0.3;
        }

        return 0.7;
    }
}