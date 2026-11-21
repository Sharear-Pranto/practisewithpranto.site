<?php

namespace App\Support;

use App\Models\Question;

class ExamSnapshot
{
    // A question as it is stored in a published version (the image paths still point at the question bank here).
    public static function fromQuestion(Question $q, float $marks): array
    {
        return [
            'source_question_id' => $q->id,
            'source_chapter_id'  => $q->chapter_id,
            'group_key'          => $q->parent_id,
            'group_context'      => $q->parent ? $q->parent->context : null,
            'group_image'        => $q->parent ? $q->parent->image_path : null,
            'context'            => $q->context,
            'image'              => $q->image_path,
            'question_text'      => $q->question_text,
            'option_a'           => $q->option_a,
            'option_b'           => $q->option_b,
            'option_c'           => $q->option_c,
            'option_d'           => $q->option_d,
            'correct_option'     => $q->correct_option,
            'explanation'        => $q->explanation,
            'marks'              => $marks,
            'difficulty'         => $q->difficulty,
            'mcq_kind'           => $q->mcq_kind,
        ];
    }

    // Copies an image into the version's own folder, so editing or deleting the original cannot break the exam.
    public static function copyImage(?string $relative, int $versionId, array &$copied): ?string
    {
        if (!$relative) {
            return null;
        }

        $source = public_path($relative);

        if (!is_file($source)) {
            return null;
        }

        $dir = public_path('exam-images/v' . $versionId);

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $name = bin2hex(random_bytes(12)) . '.' . strtolower(pathinfo($source, PATHINFO_EXTENSION));
        $target = $dir . DIRECTORY_SEPARATOR . $name;

        if (!copy($source, $target)) {
            return null;
        }

        $copied[] = $target;

        return 'exam-images/v' . $versionId . '/' . $name;
    }

    public static function deleteImages(int $versionId): void
    {
        $dir = public_path('exam-images/v' . $versionId);

        if (is_dir($dir)) {
            foreach (glob($dir . DIRECTORY_SEPARATOR . '*') ?: [] as $file) {
                @unlink($file);
            }

            @rmdir($dir);
        }
    }
}