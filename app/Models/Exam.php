<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Exam extends Model
{
    protected $fillable = [
        'title', 'instructions', 'course_id', 'subject_id', 'status', 'published_version_id', 'unpublished_changes',
        'starts_at', 'ends_at', 'duration_minutes', 'marks_mode', 'marks_value', 'negative_marking', 'negative_value',
        'shuffle_questions', 'shuffle_options', 'single_session', 'log_activity', 'created_by', 'review_after_close',
    ];

    protected function casts(): array
    {
        return [
            'starts_at'           => 'datetime',
            'ends_at'             => 'datetime',
            'marks_value'         => 'float',
            'negative_value'      => 'float',
            'negative_marking'    => 'boolean',
            'shuffle_questions'   => 'boolean',
            'shuffle_options'     => 'boolean',
            'single_session'      => 'boolean',
            'log_activity'        => 'boolean',
            'review_after_close'  => 'boolean',
            'unpublished_changes' => 'boolean',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function chapters(): BelongsToMany
    {
        return $this->belongsToMany(Chapter::class, 'exam_chapters', 'exam_id', 'chapter_id');
    }

    // The working list of questions (order it by exam_draft_questions.position where the order matters).
    public function draftQuestions(): BelongsToMany
    {
        return $this->belongsToMany(Question::class, 'exam_draft_questions', 'exam_id', 'question_id')->withPivot('position');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(ExamVersion::class)->orderByDesc('version');
    }

    // The version students get.
    public function currentVersion(): BelongsTo
    {
        return $this->belongsTo(ExamVersion::class, 'published_version_id');
    }

    public function marksPerQuestion(int $count): float
    {
        if ($this->marks_mode === 'total') {
            return $count > 0 ? round($this->marks_value / $count, 4) : 0.0;
        }

        return (float) $this->marks_value;
    }

    public function totalMarks(int $count): float
    {
        return $this->marks_mode === 'total' ? (float) $this->marks_value : round($this->marks_value * $count, 2);
    }

    // draft | upcoming | ongoing | ended | cancelled
    public function phase(): string
    {
        if ($this->status === 'cancelled') {
            return 'cancelled';
        }

        $version = $this->status === 'published' ? $this->currentVersion : null;

        if (!$version) {
            return 'draft';
        }

        if ($version->starts_at->gt(now())) {
            return 'upcoming';
        }

        return $version->ends_at->lt(now()) ? 'ended' : 'ongoing';
    }

    // How many students have started this exam (the attempts table is created in the next part).
    public function attemptsCount(): int
    {
        return Schema::hasTable('exam_attempts') ? DB::table('exam_attempts')->where('exam_id', $this->id)->count() : 0;
    }

    public static function ongoingCount(): int
    {
        return static::where('status', 'published')
            ->whereHas('currentVersion', fn ($q) => $q->where('starts_at', '<=', now())->where('ends_at', '>=', now()))
            ->count();
    }

    public static function upcomingCount(): int
    {
        return static::where('status', 'published')
            ->whereHas('currentVersion', fn ($q) => $q->where('starts_at', '>', now()))
            ->count();
    }
}