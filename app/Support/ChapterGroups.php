<?php

namespace App\Support;

// Chapters such as "বীজগণিতীয় সূত্রাবলি ও প্রয়োগ-৪.১" and "...-৪.২" are the parts of one main chapter
// ("বীজগণিতীয় সূত্রাবলি ও প্রয়োগ"). A name without a trailing dotted number stays a normal chapter,
// and so does a main chapter that has only one part.
class ChapterGroups
{
    // ['title' => text before the number, 'label' => '৪.১', 'numbers' => [4, 1]], or null for a normal chapter
    public static function parse(string $name): ?array
    {
        $name = trim((string) preg_replace('/\s+/u', ' ', $name));
        $ascii = strtr($name, Phone::ASCII_DIGITS);

        if (!preg_match('/^(.*?)[\s\-\x{2013}\x{2014}:]*\(?(\d+(?:\.\d+)+)\)?$/u', $ascii, $m, PREG_OFFSET_CAPTURE)) {
            return null;
        }

        // the digits were replaced one character for one character, so positions are the same in the original name
        $titleLength = mb_strlen($m[1][0]);
        $title = mb_substr($name, 0, $titleLength);

        if ($title === '') {
            return null;
        }

        $offset = mb_strlen(substr($ascii, 0, $m[2][1]));

        return [
            'title'   => $title,
            'label'   => mb_substr($name, $offset, mb_strlen($m[2][0])),
            'numbers' => array_map('intval', explode('.', $m[2][0])),
        ];
    }

    // The chapters of one subject (or of one course) as main chapters in their original order:
    // [['key', 'title', 'multi', 'parts' => [['id', 'label', 'name'], ...]], ...]
    public static function build(iterable $chapters): array
    {
        $groups = [];

        foreach ($chapters as $chapter) {
            $parsed = self::parse((string) $chapter->name);
            $id = (int) $chapter->id;

            if ($parsed) {
                $key = 'g' . md5($chapter->subject_id . '|' . mb_strtolower($parsed['title']));

                $groups[$key] ??= ['key' => $key, 'title' => $parsed['title'], 'first' => $id, 'parts' => []];
                $groups[$key]['first'] = min($groups[$key]['first'], $id);
                $groups[$key]['parts'][] = ['id' => $id, 'label' => $parsed['label'], 'name' => (string) $chapter->name, 'numbers' => $parsed['numbers']];
            } else {
                $groups['c' . $id] = [
                    'key'   => 'c' . $id,
                    'title' => (string) $chapter->name,
                    'first' => $id,
                    'parts' => [['id' => $id, 'label' => null, 'name' => (string) $chapter->name, 'numbers' => []]],
                ];
            }
        }

        foreach ($groups as &$group) {
            if (count($group['parts']) === 1) {
                $group['title'] = $group['parts'][0]['name'];
                $group['parts'][0]['label'] = null;
            } else {
                usort($group['parts'], fn ($a, $b) => $a['numbers'] <=> $b['numbers']);
            }

            $group['multi'] = count($group['parts']) > 1;
        }

        unset($group);

        usort($groups, fn ($a, $b) => $a['first'] <=> $b['first']);

        return array_values($groups);
    }

    // The chapter ids of a main chapter (used when a student picks a main chapter without choosing parts).
    public static function ids(array $group): array
    {
        return array_column($group['parts'], 'id');
    }
}