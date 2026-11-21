<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamAnswer extends Model
{
    public $timestamps = false;

    protected $fillable = ['attempt_id', 'exam_question_id', 'selected_option', 'is_correct', 'answered_at'];

    protected function casts(): array
    {
        return ['is_correct' => 'boolean', 'answered_at' => 'datetime'];
    }
}