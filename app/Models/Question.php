<?php

namespace App\Models;

use App\Support\CourseScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Question extends Model
{
    public const DIFFICULTIES = ['easy' => 'Easy', 'medium' => 'Medium', 'hard' => 'Hard'];

    protected $fillable = [
        'subject_id',
        'chapter_id',
        'type',
        'mcq_kind',
        'parent_id',
        'link_position',
        'context',
        'image_path',
        'question_text',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_option',
        'answer_text',
        'answer_lines',
        'answer_style',
        'difficulty',
        'explanation',
    ];

    protected static function booted(): void
    {
        // A moderator limited to courses can only put questions into the chapters of their courses.
        static::saving(function (Question $question) {
            $user = auth()->user();

            if ($user && $user->isStaff() && (!$question->exists || $question->isDirty('chapter_id'))) {
                abort_unless(
                    CourseScope::canUseChapter($user, (int) $question->chapter_id),
                    403,
                    'You can only use chapters of the courses assigned to you.'
                );
            }
        });
    }

    // Adds "exams_used": in how many different examinations this question was used.
    public function scopeWithExamUses(Builder $query): Builder
    {
        return $query->addSelect(['exams_used' => DB::table('exam_questions')
            ->join('exam_versions', 'exam_versions.id', '=', 'exam_questions.exam_version_id')
            ->selectRaw('count(distinct exam_versions.exam_id)')
            ->whereColumn('exam_questions.source_question_id', 'questions.id')]);
    }

    // Only the questions this person may manage (course limits).
    public function scopeVisibleTo(Builder $query, ?User $user): Builder
    {
        $ids = CourseScope::chapterIds($user);

        return $ids === null ? $query : $query->whereIn('chapter_id', $ids ?: [0]);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }

    public function parts(): HasMany
    {
        return $this->hasMany(CqPart::class);
    }

    // For a Type 3 (contextual) question: the context it is linked under.
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'parent_id');
    }

    // For a Type 3 (contextual) question: its linked Type 1 / Type 2 questions, in linking order.
    public function linked(): HasMany
    {
        return $this->hasMany(Question::class, 'parent_id')->orderBy('link_position')->orderBy('id');
    }

    // The generated papers this question was used in (exams are added in a later phase).
    public function papers(): BelongsToMany
    {
        return $this->belongsToMany(GeneratedPaper::class, 'generated_paper_questions', 'question_id', 'paper_id');
    }
}