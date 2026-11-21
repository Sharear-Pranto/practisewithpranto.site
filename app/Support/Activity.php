<?php

namespace App\Support;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Activity
{
    // Records who did what. A logging problem never stops the action itself.
    public static function log(string $action, ?string $description = null, ?Model $subject = null, array $properties = [], ?User $actor = null): void
    {
        try {
            $actor ??= auth()->user();

            ActivityLog::create([
                'user_id'      => $actor?->id,
                'user_name'    => $actor ? ($actor->name ?: $actor->email) : null,
                'role'         => $actor?->role,
                'action'       => $action,
                'subject_type' => $subject ? class_basename($subject) : null,
                'subject_id'   => $subject?->getKey(),
                'description'  => $description,
                'properties'   => $properties ?: null,
                'ip'           => request()->ip(),
                'created_at'   => now(),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}