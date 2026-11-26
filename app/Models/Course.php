<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends Model
{
    protected $fillable = ['title', 'description', 'is_active', 'created_by', 'expiry_enabled', 'starts_at', 'ends_at'];

    protected function casts(): array
    {
        return [
            'is_active'      => 'boolean',
            'expiry_enabled' => 'boolean',
            'starts_at'      => 'datetime',
            'ends_at'        => 'datetime',
        ];
    }

    public function moderators(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_moderator', 'course_id', 'user_id');
    }

    public function chapters(): BelongsToMany
    {
        return $this->belongsToMany(Chapter::class, 'course_chapter', 'course_id', 'chapter_id');
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_student', 'course_id', 'user_id')
            ->withPivot('enrolled_by')
            ->withTimestamps();
    }

    // Courses whose time window allows access right now (courses without a time limit always do).
    public function scopeOpenNow(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->where('courses.expiry_enabled', false)
                ->orWhere(function (Builder $w) {
                    $w->where(fn ($s) => $s->whereNull('courses.starts_at')->orWhere('courses.starts_at', '<=', now()))
                        ->where(fn ($e) => $e->whereNull('courses.ends_at')->orWhere('courses.ends_at', '>', now()));
                });
        });
    }

    // off (no time limit) | open | upcoming | expired
    public function availability(): array
    {
        if (!$this->expiry_enabled) {
            return ['key' => 'off', 'label' => 'No time limit'];
        }

        if ($this->starts_at && $this->starts_at->gt(now())) {
            return ['key' => 'upcoming', 'label' => 'Not started'];
        }

        if ($this->ends_at && $this->ends_at->lte(now())) {
            return ['key' => 'expired', 'label' => 'Expired'];
        }

        return ['key' => 'open', 'label' => 'Open'];
    }

    public function isOpen(): bool
    {
        return in_array($this->availability()['key'], ['off', 'open'], true);
    }
}