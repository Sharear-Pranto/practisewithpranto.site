<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamAttempt extends Model
{
    protected $fillable = [
        'exam_id', 'exam_version_id', 'user_id', 'status', 'started_at', 'deadline_at', 'submitted_at', 'submit_reason',
        'question_order', 'option_orders', 'session_id', 'last_seen_at', 'ip', 'user_agent',
        'score', 'auto_score', 'adjusted', 'correct_count', 'wrong_count', 'unanswered_count',
    ];

    protected function casts(): array
    {
        return [
            'started_at'     => 'datetime',
            'deadline_at'    => 'datetime',
            'submitted_at'   => 'datetime',
            'last_seen_at'   => 'datetime',
            'question_order' => 'array',
            'option_orders'  => 'array',
            'score'          => 'float',
            'auto_score'     => 'float',
            'adjusted'       => 'boolean',
        ];
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(ExamVersion::class, 'exam_version_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function answers(): HasMany
    {
        return $this->hasMany(ExamAnswer::class, 'attempt_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(ExamEvent::class, 'attempt_id');
    }

    public function adjustments(): HasMany
    {
        return $this->hasMany(MarkAdjustment::class, 'attempt_id')->orderByDesc('id');
    }
}