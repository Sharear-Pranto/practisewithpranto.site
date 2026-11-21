<?php

namespace App\Services;

use App\Models\User;
use App\Models\VerificationCode;

// Short numeric codes sent by SMS or email. Only a hash is stored; a code expires after 10 minutes
// and stops working after 5 wrong tries.
class VerificationCodes
{
    private const TTL_MINUTES = 10;
    private const COOLDOWN_SECONDS = 60;
    private const MAX_ATTEMPTS = 5;

    // Creates a code (replacing an older one). Returns null when one was sent less than a minute ago.
    public function issue(User $user, string $purpose, ?string $target = null): ?string
    {
        $recent = VerificationCode::where('user_id', $user->id)->where('purpose', $purpose)->latest('id')->first();

        if ($recent && $recent->created_at && $recent->created_at->gt(now()->subSeconds(self::COOLDOWN_SECONDS))) {
            return null;
        }

        $this->clear($user, $purpose);

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        VerificationCode::create([
            'user_id'    => $user->id,
            'purpose'    => $purpose,
            'target'     => $target,
            'code_hash'  => $this->hash($code),
            'attempts'   => 0,
            'expires_at' => now()->addMinutes(self::TTL_MINUTES),
            'created_at' => now(),
        ]);

        return $code;
    }

    // The code currently waiting to be entered, if any.
    public function pending(User $user, string $purpose): ?VerificationCode
    {
        return VerificationCode::where('user_id', $user->id)
            ->where('purpose', $purpose)
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();
    }

    // Returns the target the code was sent to ('' when there was none), or null when the code is wrong.
    public function check(User $user, string $purpose, string $code): ?string
    {
        $row = $this->pending($user, $purpose);

        if (!$row) {
            return null;
        }

        if ($row->attempts >= self::MAX_ATTEMPTS) {
            $row->delete();

            return null;
        }

        if (!hash_equals($row->code_hash, $this->hash($code))) {
            $row->increment('attempts');

            return null;
        }

        $target = (string) $row->target;
        $this->clear($user, $purpose);

        return $target;
    }

    public function clear(User $user, string $purpose): void
    {
        VerificationCode::where('user_id', $user->id)->where('purpose', $purpose)->delete();
    }

    private function hash(string $code): string
    {
        return hash_hmac('sha256', $code, (string) config('app.key'));
    }
}