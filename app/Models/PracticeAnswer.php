<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PracticeAnswer extends Model
{
    public $timestamps = false;

    protected $fillable = ['user_id', 'question_id', 'chapter_id', 'selected_option', 'is_correct', 'created_at'];

    protected function casts(): array
    {
        return ['is_correct' => 'boolean', 'created_at' => 'datetime'];
    }
}