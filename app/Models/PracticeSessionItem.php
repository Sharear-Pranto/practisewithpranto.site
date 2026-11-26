<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PracticeSessionItem extends Model
{
    public $timestamps = false;

    protected $fillable = ['session_id', 'position', 'question_id', 'selected_option', 'is_correct', 'flagged', 'answered_at'];

    protected function casts(): array
    {
        return [
            'is_correct'  => 'boolean',
            'flagged'     => 'boolean',
            'answered_at' => 'datetime',
        ];
    }
}