<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\VerificationCodes;
use App\Support\Activity;
use App\Support\Phone;
use App\Support\Sms;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

// Phone number and recovery email of the signed-in student. A new value is saved only after the student
// enters the code that was sent to it.
class ProfileController extends Controller
{
    private const PHONE_HELP = 'Enter a valid Bangladesh mobile number, such as 01712345678 or +8801712345678.';
    private const WAIT = 'A code was sent a moment ago. Please wait a minute before asking for another one.';

    public function __construct(private VerificationCodes $codes)
    {
    }

    private function deliver(string $channel, string $to, string $code): bool
    {
        $text = 'Your ' . config('app.name') . ' verification code is ' . $code . '. It expires in 10 minutes.';

        try {
            if ($channel === 'phone') {
                Sms::send($to, $text);
            } else {
                Mail::raw($text . "\n\nIf you did not ask for this, you can ignore this email.", fn ($message) => $message->to($to)->subject('Your verification code'));
            }

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }

    // ---------------------------------------------------------------- phone

    public function startPhone(Request $request)
    {
        $student = $request->user();

        $data = $request->validate([
            'phone'            => ['required', 'string', 'max:30'],
            'current_password' => ['required', 'current_password'],
        ]);

        $phone = Phone::normalize($data['phone']);

        if (!$phone) {
            return back()->withInput($request->only('phone'))->withErrors(['phone' => self::PHONE_HELP]);
        }

        if ($student->phone === $phone && $student->phone_verified_at) {
            return back()->withErrors(['phone' => 'This is already your verified phone number.']);
        }

        if (User::withTrashed()->where('phone', $phone)->where('id', '!=', $student->id)->exists()) {
            return back()->withInput($request->only('phone'))->withErrors(['phone' => 'This phone number is already registered.']);
        }

        $code = $this->codes->issue($student, 'phone', $phone);

        if ($code === null) {
            return back()->withErrors(['phone' => self::WAIT]);
        }

        if (!$this->deliver('phone', $phone, $code)) {
            return back()->withErrors(['phone' => 'The code could not be sent. Please try again later.']);
        }

        return back()->with('success', 'We sent a 6-digit code to ' . Phone::display($phone) . '. Enter it below to confirm the number.');
    }

    public function resendPhone(Request $request)
    {
        $student = $request->user();
        $pending = $this->codes->pending($student, 'phone');

        if (!$pending) {
            return back()->withErrors(['phone' => 'Please start again by entering the phone number.']);
        }

        $code = $this->codes->issue($student, 'phone', $pending->target);

        if ($code === null) {
            return back()->withErrors(['code' => self::WAIT]);
        }

        $this->deliver('phone', $pending->target, $code);

        return back()->with('success', 'A new code was sent to ' . Phone::display($pending->target) . '.');
    }

    public function verifyPhone(Request $request)
    {
        $student = $request->user();
        $request->validate(['code' => ['required', 'digits:6']]);

        $target = $this->codes->check($student, 'phone', $request->input('code'));

        if ($target === null || $target === '') {
            return back()->withErrors(['code' => 'That code is not correct or has expired.']);
        }

        if (User::withTrashed()->where('phone', $target)->where('id', '!=', $student->id)->exists()) {
            return back()->withErrors(['code' => 'This phone number was registered by someone else in the meantime.']);
        }

        try {
            $student->forceFill(['phone' => $target, 'phone_verified_at' => now()])->save();
        } catch (QueryException $e) {
            return back()->withErrors(['code' => 'This phone number is already registered.']);
        }

        Activity::log('student.phone_verified', 'Verified phone number ' . $target . '.', $student);

        return redirect()->route('student.account')->with('success', 'Your phone number was verified and saved.');
    }

    // ---------------------------------------------------------------- email

    public function startEmail(Request $request)
    {
        $student = $request->user();

        $data = $request->validate([
            'email'            => ['required', 'email:rfc', 'max:255'],
            'current_password' => ['required', 'current_password'],
        ]);

        $email = Str::lower(trim($data['email']));

        if ($student->recovery_email === $email) {
            return back()->withErrors(['email' => 'This is already your verified recovery email.']);
        }

        $taken = User::withTrashed()
            ->where('role', User::ROLE_STUDENT)
            ->where('id', '!=', $student->id)
            ->where(fn ($q) => $q->where('recovery_email', $email)->orWhere('email', $email))
            ->exists();

        if ($taken) {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'This email is already used by another student account.']);
        }

        $code = $this->codes->issue($student, 'email', $email);

        if ($code === null) {
            return back()->withErrors(['email' => self::WAIT]);
        }

        if (!$this->deliver('email', $email, $code)) {
            return back()->withErrors(['email' => 'The email could not be sent. Please try again later.']);
        }

        return back()->with('success', 'We sent a 6-digit code to ' . $email . '. Enter it below to confirm the address.');
    }

    public function resendEmail(Request $request)
    {
        $student = $request->user();
        $pending = $this->codes->pending($student, 'email');

        if (!$pending) {
            return back()->withErrors(['email' => 'Please start again by entering the email address.']);
        }

        $code = $this->codes->issue($student, 'email', $pending->target);

        if ($code === null) {
            return back()->withErrors(['code' => self::WAIT]);
        }

        $this->deliver('email', $pending->target, $code);

        return back()->with('success', 'A new code was sent to ' . $pending->target . '.');
    }

    public function verifyEmail(Request $request)
    {
        $student = $request->user();
        $request->validate(['code' => ['required', 'digits:6']]);

        $target = $this->codes->check($student, 'email', $request->input('code'));

        if ($target === null || $target === '') {
            return back()->withErrors(['code' => 'That code is not correct or has expired.']);
        }

        $taken = User::withTrashed()
            ->where('role', User::ROLE_STUDENT)
            ->where('id', '!=', $student->id)
            ->where(fn ($q) => $q->where('recovery_email', $target)->orWhere('email', $target))
            ->exists();

        if ($taken) {
            return back()->withErrors(['code' => 'This email was used by another account in the meantime.']);
        }

        try {
            $student->forceFill(['recovery_email' => $target, 'recovery_email_verified_at' => now()])->save();
        } catch (QueryException $e) {
            return back()->withErrors(['code' => 'This email is already used by another student account.']);
        }

        Activity::log('student.recovery_email_verified', 'Verified recovery email ' . $target . '.', $student);

        return redirect()->route('student.account')->with('success', 'Your recovery email was verified and saved.');
    }

    public function removeEmail(Request $request)
    {
        $student = $request->user();

        $request->validate(['current_password' => ['required', 'current_password']]);

        $student->forceFill(['recovery_email' => null, 'recovery_email_verified_at' => null])->save();
        $this->codes->clear($student, 'email');

        Activity::log('student.recovery_email_removed', 'Removed the recovery email.', $student);

        return redirect()->route('student.account')->with('success', 'Your recovery email was removed. Password recovery will use your phone number.');
    }
}