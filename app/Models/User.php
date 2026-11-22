<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_MODERATOR = 'moderator';
    public const ROLE_STUDENT = 'student';

    // student_id is deliberately not here: it is set once, when the student account is created.
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'permissions',
        'restrict_courses',
        'created_by',
        'last_login_at',
        'phone',
        'phone_verified_at',
        'recovery_email',
        'recovery_email_verified_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at'          => 'datetime',
            'password'                   => 'hashed',
            'permissions'                => 'array',
            'restrict_courses'           => 'boolean',
            'last_login_at'              => 'datetime',
            'phone_verified_at'          => 'datetime',
            'recovery_email_verified_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // The Student ID is permanent: once it exists, any attempt to change it is undone.
        static::updating(function (User $user) {
            if ($user->isDirty('student_id') && $user->getOriginal('student_id') !== null) {
                $user->student_id = $user->getOriginal('student_id');
            }
        });
    }

    // True once the first Admin exists (even if that row were ever soft-deleted).
    public static function adminExists(): bool
    {
        return static::withTrashed()->where('role', self::ROLE_ADMIN)->exists();
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isModerator(): bool
    {
        return $this->role === self::ROLE_MODERATOR;
    }

    public function isStudent(): bool
    {
        return $this->role === self::ROLE_STUDENT;
    }

    public function isStaff(): bool
    {
        return $this->isAdmin() || $this->isModerator();
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    // The one place that answers "may this person do X?". Read fresh on every request, so changes apply at once.
    public function allows(string $permission): bool
    {
        if (!$this->isStaff() || !$this->isActive()) {
            return false;
        }

        if ($this->isAdmin()) {
            return true;
        }

        $granted = (array) ($this->permissions ?? []);

        return in_array('admin.full', $granted, true) || in_array($permission, $granted, true);
    }

    public function allowsAny(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->allows($permission)) {
                return true;
            }
        }

        return false;
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_moderator', 'user_id', 'course_id');
    }

    // null = all courses; otherwise only these course ids.
    public function accessibleCourseIds(): ?array
    {
        if ($this->isAdmin() || !$this->restrict_courses || in_array('admin.full', (array) ($this->permissions ?? []), true)) {
            return null;
        }

        return $this->courses()->pluck('courses.id')->map(fn ($id) => (int) $id)->all();
    }

    public function canAccessCourse(int $courseId): bool
    {
        $ids = $this->accessibleCourseIds();

        return $ids === null || in_array($courseId, $ids, true);
    }

    public function enrolledCourses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_student', 'user_id', 'course_id')
            ->withPivot('enrolled_by')
            ->withTimestamps();
    }

    // The students this person may see: all of them for the Admin and for moderators that are not limited
    // to courses; otherwise students enrolled in one of their courses, plus students with no course yet
    // (so that they can be enrolled).
    public static function studentsVisibleTo(self $actor, bool $trashed = false)
    {
        $query = $trashed ? static::onlyTrashed() : static::query();
        $query->where('role', self::ROLE_STUDENT);

        $ids = $actor->accessibleCourseIds();

        if ($ids !== null) {
            $query->where(function ($q) use ($ids) {
                $q->whereHas('enrolledCourses', fn ($c) => $c->whereIn('courses.id', $ids))
                    ->orWhereDoesntHave('enrolledCourses');
            });
        }

        return $query;
    }

    // Signs this person out of every device (optionally keeping the current one).
    public function forgetSessions(?string $exceptSessionId = null): void
    {

        // a student has one active device: ending the sessions frees (or re-points) that slot, whatever the session driver is
        if ($this->isStudent()) {
            DB::table('users')->where('id', $this->id)->update([
                'active_session_id' => $exceptSessionId ?: \App\Support\StudentSession::REVOKED,
            ]);
        }
        if (config('session.driver') !== 'database') {
            return;
        }

        DB::table(config('session.table', 'sessions'))
            ->where('user_id', $this->id)
            ->when($exceptSessionId, fn ($query) => $query->where('id', '!=', $exceptSessionId))
            ->delete();
    }
}