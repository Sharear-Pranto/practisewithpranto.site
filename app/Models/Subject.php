<?php

namespace App\Models;

use App\Support\CourseScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Subject extends Model
{
    public function chapters(): HasMany
    {
        return $this->hasMany(Chapter::class);
    }

    // All subjects with their chapters. A moderator limited to courses only gets the chapters of their courses.
    public static function forUser(?User $user): Collection
    {
        $subjects = static::with('chapters')->orderBy('class_level')->orderBy('id')->get();
        $allowed = CourseScope::chapterIds($user);

        if ($allowed === null) {
            return $subjects;
        }

        foreach ($subjects as $subject) {
            $subject->setRelation('chapters', $subject->chapters->whereIn('id', $allowed)->values());
        }

        return $subjects->filter(fn ($s) => $s->chapters->isNotEmpty())->values();
    }
}