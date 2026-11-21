<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Str;

class StudentLookup
{
    // Finds one student by Student ID, phone number, verified recovery email or (old accounts) email.
    public static function find(string $term, ?User $actor = null, bool $activeOnly = false, bool $allowEmail = true): ?User
    {
        $term = trim($term);

        if ($term === '') {
            return null;
        }

        $query = $actor ? User::studentsVisibleTo($actor) : User::query()->where('role', User::ROLE_STUDENT);

        if ($activeOnly) {
            $query->where('status', 'active');
        }

        $id = StudentId::clean($term);
        $phone = Phone::normalize($term);

        $query->where(function ($w) use ($term, $id, $phone, $allowEmail) {
            $w->whereRaw('1 = 0');

            if ($id !== '') {
                $w->orWhere('student_id', $id);
            }

            if ($phone) {
                $w->orWhere('phone', $phone);
            }

            if (str_contains($term, '@')) {
                $w->orWhere('recovery_email', Str::lower($term));

                if ($allowEmail) {
                    $w->orWhere('email', $term);
                }
            }
        });

        return $query->first();
    }
}