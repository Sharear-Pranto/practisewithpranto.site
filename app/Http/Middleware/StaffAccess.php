<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

// Lets a request through only for a signed-in, active Admin or Moderator.
// Permissions listed after the colon are alternatives: any one of them is enough.
class StaffAccess
{
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->guest($this->loginUrl());
        }

        if ($user->isStudent()) {
            abort(403, 'This area is for the administration team only.');
        }

        if (!$user->isStaff() || !$user->isActive()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect($this->loginUrl())->withErrors(['email' => 'This account is not active.']);
        }

        if ($permissions && !$user->allowsAny($permissions)) {
            abort(403, 'You do not have permission to do this.');
        }

        return $next($request);
    }

    private function loginUrl(): string
    {
        return User::adminExists() ? route('admin.login') : route('admin.register');
    }
}