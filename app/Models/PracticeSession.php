<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PracticeSession extends Model
{
    protected $fillable = ['user_id', 'course_id', 'chapter_ids', 'difficulty', 'only_new', 'status', 'current_position', 'last_activity_at'];

    protected function casts(): array
    {
        return [
            'chapter_ids'      => 'array',
            'only_new'         => 'boolean',
            'last_activity_at' => 'datetime',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(PracticeSessionItem::class, 'session_id')->orderBy('position');
    }
}