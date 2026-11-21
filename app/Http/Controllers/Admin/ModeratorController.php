<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use App\Support\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ModeratorController extends Controller
{
    private function allKeys(): array
    {
        return array_keys((array) config('permissions.list'));
    }

    // What this person may hand out: never more than they have, and only the Admin can give full privileges.
    private function grantable(User $actor): array
    {
        $all = $this->allKeys();

        if ($actor->isAdmin()) {
            return $all;
        }

        $own = (array) ($actor->permissions ?? []);
        $mine = in_array('admin.full', $own, true) ? $all : array_values(array_intersect($all, $own));

        return array_values(array_diff($mine, ['admin.full']));
    }

    private function groups(array $keys): array
    {
        $list = (array) config('permissions.list');
        $groups = [];

        foreach ($keys as $key) {
            $groups[$list[$key]['group']][$key] = $list[$key];
        }

        return $groups;
    }

    private function rules(?User $moderator, array $grantable): array
    {
        return [
            'name'            => ['required', 'string', 'max:100'],
            'email'           => ['required', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($moderator?->id)],
            'password'        => [$moderator ? 'nullable' : 'required', 'confirmed', Password::min(8)->letters()->numbers()],
            'permissions'     => ['nullable', 'array'],
            'permissions.*'   => ['string', Rule::in($grantable)],
            'restrict_courses' => ['nullable', 'boolean'],
            'course_ids'      => ['nullable', 'array'],
            'course_ids.*'    => ['integer', Rule::exists('courses', 'id')],
        ];
    }

    // The courses to save: none unless the moderator is limited to courses, and never more than the person assigning has.
    private function courseIds(User $actor, array $data): array
    {
        if (empty($data['restrict_courses'])) {
            return [];
        }

        $ids = array_map('intval', (array) ($data['course_ids'] ?? []));
        $mine = $actor->accessibleCourseIds();

        return $mine === null ? $ids : array_values(array_intersect($ids, $mine));
    }

    private function guardTarget(User $actor, User $moderator): void
    {
        abort_if(
            !$actor->isAdmin() && in_array('admin.full', (array) ($moderator->permissions ?? []), true),
            403,
            'Only the Admin can change a moderator with full privileges.'
        );
    }

    public function index(Request $request)
    {
        $moderators = User::where('role', User::ROLE_MODERATOR)->withCount('courses')->orderBy('name')->get();
        $creators = User::withTrashed()->whereIn('id', $moderators->pluck('created_by')->filter()->all())->pluck('name', 'id');

        return view('admin.moderators.index', [
            'moderators' => $moderators,
            'creators'   => $creators,
            'actor'      => $request->user(),
            'total'      => count($this->allKeys()),
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.moderators.form', [
            'moderator' => null,
            'groups'    => $this->groups($this->grantable($request->user())),
            'courses'   => Course::orderBy('title')->get(),
            'selected'  => [],
            'chosen'    => [],
        ]);
    }

    public function store(Request $request)
    {
        $actor = $request->user();
        $data = $request->validate($this->rules(null, $this->grantable($actor)));
        $courseIds = $this->courseIds($actor, $data);

        $moderator = DB::transaction(function () use ($data, $actor, $courseIds) {
            $user = new User([
                'name'             => $data['name'],
                'email'            => $data['email'],
                'password'         => $data['password'],
                'role'             => User::ROLE_MODERATOR,
                'status'           => 'active',
                'permissions'      => array_values($data['permissions'] ?? []),
                'restrict_courses' => !empty($data['restrict_courses']),
                'created_by'       => $actor->id,
            ]);
            $user->save();
            $user->courses()->sync($courseIds);

            return $user;
        });

        Activity::log('moderator.created', 'Added moderator ' . $moderator->email . '.', $moderator, [
            'permissions' => $moderator->permissions,
            'courses'     => $courseIds,
        ]);

        return redirect()->route('admin.moderators.index')->with('success', 'Moderator added.');
    }

    public function edit(Request $request, User $moderator)
    {
        $this->guardTarget($request->user(), $moderator);

        return view('admin.moderators.form', [
            'moderator' => $moderator,
            'groups'    => $this->groups($this->grantable($request->user())),
            'courses'   => Course::orderBy('title')->get(),
            'selected'  => (array) ($moderator->permissions ?? []),
            'chosen'    => $moderator->courses()->pluck('courses.id')->all(),
        ]);
    }

    public function update(Request $request, User $moderator)
    {
        $actor = $request->user();
        $this->guardTarget($actor, $moderator);

        $data = $request->validate($this->rules($moderator, $this->grantable($actor)));
        $courseIds = $this->courseIds($actor, $data);
        $before = (array) ($moderator->permissions ?? []);
        $after = array_values($data['permissions'] ?? []);

        DB::transaction(function () use ($moderator, $data, $after, $courseIds) {
            $moderator->name = $data['name'];
            $moderator->email = $data['email'];
            $moderator->permissions = $after;
            $moderator->restrict_courses = !empty($data['restrict_courses']);

            if (!empty($data['password'])) {
                $moderator->password = $data['password'];
            }

            $moderator->save();
            $moderator->courses()->sync($courseIds);
        });

        if (!empty($data['password'])) {
            $moderator->forgetSessions();
            Activity::log('moderator.password_reset', 'Reset the password of ' . $moderator->email . '.', $moderator);
        }

        sort($before);
        $sortedAfter = $after;
        sort($sortedAfter);

        Activity::log(
            $before !== $sortedAfter ? 'moderator.permissions_changed' : 'moderator.updated',
            'Updated moderator ' . $moderator->email . '.',
            $moderator,
            ['permissions' => ['before' => $before, 'after' => $sortedAfter], 'courses' => $courseIds]
        );

        return redirect()->route('admin.moderators.index')->with('success', 'Moderator updated. The new permissions apply immediately.');
    }

    public function status(Request $request, User $moderator)
    {
        $this->guardTarget($request->user(), $moderator);

        $moderator->status = $moderator->status === 'active' ? 'inactive' : 'active';
        $moderator->save();

        if (!$moderator->isActive()) {
            $moderator->forgetSessions();
        }

        Activity::log('moderator.' . ($moderator->isActive() ? 'activated' : 'deactivated'), ucfirst($moderator->status) . ': ' . $moderator->email . '.', $moderator);

        return back()->with('success', 'Moderator ' . ($moderator->isActive() ? 'activated.' : 'deactivated. They were signed out.'));
    }

    public function destroy(Request $request, User $moderator)
    {
        $actor = $request->user();

        abort_if($moderator->id === $actor->id, 403, 'You cannot remove your own account.');
        abort_if(!$actor->isAdmin() && (int) $moderator->created_by !== (int) $actor->id, 403, 'You can only remove moderators you added.');
        $this->guardTarget($actor, $moderator);

        $email = $moderator->email;

        DB::transaction(function () use ($moderator) {
            $moderator->forgetSessions();
            $moderator->courses()->detach();
            $moderator->forceDelete();
        });

        Activity::log('moderator.removed', 'Removed moderator ' . $email . '.');

        return redirect()->route('admin.moderators.index')->with('success', 'Moderator removed.');
    }
}