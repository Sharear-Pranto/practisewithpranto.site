<?php

namespace App\Http\Middleware;

use App\Support\StudentSession;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

// Lets a request through only for a signed-in, active student whose session is the account's one active session.
class StudentAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            if ($request->expectsJson()) {
                return $this->ended($request, 'Your session has ended. Please sign in again.', 'expired');
            }

            return redirect()->guest(route('student.login'));
        }

        if ($user->isStaff()) {
            return redirect()->route('admin.dashboard');
        }

        if (!$user->isStudent() || !$user->isActive()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return $this->ended($request, 'Your account is not active. Please contact the administrator.', 'signed_out');
            }

            return redirect()->route('student.login')
                ->withErrors(['student_id' => 'Your account is not active. Please contact the administrator.']);
        }

        $current = $request->session()->getId();
        $active = $user->active_session_id;

        if ($active === null) {
            // an account that was signed in before this rule existed: the first device to come back becomes the active one
            $adopted = DB::table('users')->where('id', $user->id)->whereNull('active_session_id')->update([
                'active_session_id'  => $current,
                'session_started_at' => now(),
                'session_ip'         => $request->ip(),
                'session_agent'      => mb_substr((string) $request->userAgent(), 0, 255),
            ]);

            $active = $adopted ? $current : DB::table('users')->where('id', $user->id)->value('active_session_id');
        }

        if ($active !== $current) {
            $revoked = $active === StudentSession::REVOKED;

            // this only ends THIS device's session; the active device's record is left alone
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return $this->ended(
                $request,
                $revoked ? 'You were signed out. Please sign in again.' : 'Your account has been logged in from another device. Please log in again.',
                $revoked ? 'signed_out' : 'other_device'
            );
        }

        return $next($request);
    }

    // The sign-in page shows the reason (?reason=...). Background requests get 401 and the page moves there.
    private function ended(Request $request, string $message, string $reason): Response
    {
        $url = route('student.login', ['reason' => $reason]);

        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'redirect' => $url], 401);
        }

        return redirect($url);
    }
}