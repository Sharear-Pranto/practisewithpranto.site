<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Activity;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // /admin sends everyone to the right place.
    public function entry()
    {
        if (!User::adminExists()) {
            return redirect()->route('admin.register');
        }

        $user = Auth::user();

        return redirect()->route($user && $user->isStaff() ? 'admin.dashboard' : 'admin.login');
    }

    public function showRegister()
    {
        abort_if(User::adminExists(), 404);

        return view('admin.auth.register');
    }

    // Creates the first and only Admin. After this, registration is closed for good.
    public function register(Request $request)
    {
        abort_if(User::adminExists(), 404);

        $data = $request->validate([
            'email'    => ['required', 'email:rfc', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        try {
            $admin = DB::transaction(function () use ($data) {
                // checked again inside the transaction; the unique admin_lock column is the final guard
                if (User::withTrashed()->where('role', User::ROLE_ADMIN)->lockForUpdate()->exists()) {
                    abort(404);
                }

                $user = new User([
                    'name'     => 'Admin',
                    'email'    => $data['email'],
                    'password' => $data['password'],
                    'role'     => User::ROLE_ADMIN,
                    'status'   => 'active',
                ]);
                $user->admin_lock = 1;
                $user->save();

                return $user;
            });
        } catch (QueryException $e) {
            // someone else registered at the same moment, or the email is already taken
            return redirect()->route('admin.entry');
        }

        Auth::login($admin);
        $request->session()->regenerate();
        $admin->forceFill(['last_login_at' => now()])->save();

        Activity::log('admin.registered', 'The Admin account was created.', $admin, [], $admin);

        return redirect()->route('admin.dashboard')->with('success', 'Welcome! Your Admin account is ready.');
    }

    public function showLogin()
    {
        if (!User::adminExists()) {
            return redirect()->route('admin.register');
        }

        if (Auth::check() && Auth::user()->isStaff()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        if (!User::adminExists()) {
            return redirect()->route('admin.register');
        }

        $input = $request->validate([
            'email'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $key = Str::lower($input['email']) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Too many attempts. Please try again in ' . $seconds . ' seconds.']);
        }

        $ok = Auth::attempt([
            'email'    => $input['email'],
            'password' => $input['password'],
            'status'   => 'active',
            fn ($query) => $query->whereIn('role', [User::ROLE_ADMIN, User::ROLE_MODERATOR]),
        ]);

        if (!$ok) {
            RateLimiter::hit($key, 60);
            Activity::log('auth.failed', 'Failed sign-in attempt for ' . $input['email'] . '.');

            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'These credentials do not match an active account.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        $user = Auth::user();
        $user->forceFill(['last_login_at' => now()])->save();
        Activity::log('auth.login', 'Signed in.', $user);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request)
    {
        Activity::log('auth.logout', 'Signed out.');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}