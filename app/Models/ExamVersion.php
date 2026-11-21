<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamVersion extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'exam_id', 'version', 'title', 'instructions', 'starts_at', 'ends_at', 'duration_minutes',
        'total_marks', 'marks_per_question', 'question_count', 'negative_marking', 'negative_value',
        'shuffle_questions', 'shuffle_options', 'single_session', 'log_activity', 'published_by', 'published_at', 'review_after_close',
    ];

    protected function casts(): array
    {
        return [
            'starts_at'         => 'datetime',
            'ends_at'           => 'datetime',
            'published_at'      => 'datetime',
            'total_marks'       => 'float',
            'marks_per_question' => 'float',
            'negative_value'    => 'float',
            'negative_marking'  => 'boolean',
            'shuffle_questions' => 'boolean',
            'shuffle_options'   => 'boolean',
            'single_session'    => 'boolean',
            'log_activity'      => 'boolean',
            'review_after_close' => 'boolean',
        ];
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(ExamQuestion::class, 'exam_version_id')->orderBy('position');
    }
}