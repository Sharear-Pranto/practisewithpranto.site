<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Activity;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function edit(Request $request)
    {
        return view('admin.account', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $rules = [
            'name'             => ['required', 'string', 'max:100'],
            'current_password' => ['required', 'current_password'],
            'new_password'     => ['nullable', 'confirmed', Password::min(8)->letters()->numbers()],
        ];

        // only the Admin changes the sign-in email
        if ($user->isAdmin()) {
            $rules['email'] = ['required', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($user->id)];
        }

        $data = $request->validate($rules);

        $emailChanged = $user->isAdmin() && $data['email'] !== $user->email;
        $passwordChanged = !empty($data['new_password']);

        $user->name = $data['name'];

        if ($user->isAdmin()) {
            $user->email = $data['email'];
        }

        if ($passwordChanged) {
            $user->password = $data['new_password'];
        }

        $user->save();

        if ($passwordChanged) {
            $user->forgetSessions($request->session()->getId());
        }

        Activity::log('account.updated', 'Updated account details.', $user, [
            'email_changed'    => $emailChanged,
            'password_changed' => $passwordChanged,
        ]);

        return redirect()->route('admin.account')->with('success', 'Your account was updated.');
    }
}