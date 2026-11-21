<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CqPart extends Model
{
    protected $fillable = [
        'question_id',
        'part_label',
        'part_text',
        'answer_text',
        'answer_image',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}