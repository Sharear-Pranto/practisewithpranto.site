<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class GeneratedPaper extends Model
{
    protected $fillable = [
        'title',
        'exam_title',
        'duration',
        'full_marks',
        'rules_text',
        'rules_italic',
        'rules_position',
        'show_answers',
        'subject_id',
        'type',
        'requested_count',
    ];

    protected $casts = [
        'show_answers' => 'boolean',
        'rules_italic' => 'boolean',
    ];

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function chapters(): BelongsToMany
    {
        return $this->belongsToMany(
            Chapter::class,
            'generated_paper_chapters',
            'paper_id',
            'chapter_id'
        );
    }

    public function questions(): BelongsToMany
    {
        return $this->belongsToMany(
            Question::class,
            'generated_paper_questions',
            'paper_id',
            'question_id'
        )->withPivot('position', 'option_order')->orderBy('generated_paper_questions.position');
    }
}