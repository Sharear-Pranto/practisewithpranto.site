<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// A student account has one active device. users.active_session_id holds the id of the session that
// may use the account; every student request is compared with it (see StudentAccess).
class StudentSession
{
    // no session id can ever equal this, so every device is signed out at its next request
    public const REVOKED = 'revoked';

    // Called right after a successful sign-in (after the session id was renewed). The previous device is
    // signed out simply because it no longer matches. The row is locked, so two logins at the same moment
    // cannot both win: the one that commits last is the active device.
    public static function claim(User $student, Request $request): void
    {
        $new = $request->session()->getId();
        $agent = mb_substr((string) $request->userAgent(), 0, 255);

        $old = DB::transaction(function () use ($student, $new, $request, $agent) {
            $old = DB::table('users')->where('id', $student->id)->lockForUpdate()->value('active_session_id');

            DB::table('users')->where('id', $student->id)->update([
                'active_session_id'  => $new,
                'session_started_at' => now(),
                'session_ip'         => $request->ip(),
                'session_agent'      => $agent,
            ]);

            return $old;
        });

        $student->forceFill(['active_session_id' => $new])->syncOriginalAttribute('active_session_id');

        if ($old && $old !== self::REVOKED && $old !== $new) {
            Activity::log(
                'student.session_replaced',
                'Signed in on a new device; the previous device was signed out.',
                $student,
                ['ip' => $request->ip(), 'device' => self::device($agent)],
                $student
            );
        }
    }

    // A student signing out frees the slot, so a forgotten session on another device cannot come back to life.
    public static function release(?User $student, Request $request): void
    {
        if (!$student || !$student->isStudent()) {
            return;
        }

        DB::table('users')
            ->where('id', $student->id)
            ->where('active_session_id', $request->session()->getId())
            ->update(['active_session_id' => self::REVOKED]);
    }

    // Admin: end the student's session now.
    public static function revoke(User $student): void
    {
        $student->forgetSessions();
    }

    // "Chrome on Windows"
    public static function device(?string $agent): string
    {
        $agent = (string) $agent;

        $browser = match (true) {
            str_contains($agent, 'Edg/') => 'Edge',
            str_contains($agent, 'OPR/'), str_contains($agent, 'Opera') => 'Opera',
            str_contains($agent, 'Firefox/') => 'Firefox',
            str_contains($agent, 'Chrome/'), str_contains($agent, 'CriOS/') => 'Chrome',
            str_contains($agent, 'Safari/') => 'Safari',
            default => 'A browser',
        };

        $system = match (true) {
            str_contains($agent, 'Android') => 'Android',
            str_contains($agent, 'iPhone'), str_contains($agent, 'iPad') => 'iOS',
            str_contains($agent, 'Windows') => 'Windows',
            str_contains($agent, 'Mac OS') => 'macOS',
            str_contains($agent, 'Linux') => 'Linux',
            default => 'an unknown system',
        };

        return $browser . ' on ' . $system;
    }
}