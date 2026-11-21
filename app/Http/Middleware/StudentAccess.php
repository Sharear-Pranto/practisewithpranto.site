<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

// Lets a request through only for a signed-in, active student.
class StudentAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->guest(route('student.login'));
        }

        if ($user->isStaff()) {
            return redirect()->route('admin.dashboard');
        }

        if (!$user->isStudent() || !$user->isActive()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('student.login')
                ->withErrors(['email' => 'Your account is not active. Please contact the administrator.']);
        }

        return $next($request);
    }
}