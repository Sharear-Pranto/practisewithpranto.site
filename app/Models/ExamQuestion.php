<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// One question of a published version, copied in full.
class ExamQuestion extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'exam_version_id', 'position', 'source_question_id', 'source_chapter_id', 'group_key', 'group_context',
        'group_image', 'context', 'question_text', 'image', 'option_a', 'option_b', 'option_c', 'option_d',
        'correct_option', 'explanation', 'marks', 'difficulty', 'mcq_kind',
    ];
}