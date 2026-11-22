<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\VerificationCodes;
use App\Support\Activity;
use App\Support\Phone;
use App\Support\Sms;
use App\Support\StudentId;
use App\Support\StudentLookup;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    private const PHONE_HELP = 'Enter a valid Bangladesh mobile number, such as 01712345678 or +8801712345678.';

    public function __construct(private VerificationCodes $codes)
    {
    }

    public function entry()
    {
        $user = Auth::user();

        return redirect()->route($user && $user->isStudent() ? 'student.dashboard' : 'student.login');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('student.entry');
        }

        return view('student.auth.register');
    }

    public function register(Request $request)
    {
        abort_if(Auth::check(), 403, 'Please sign out first.');

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'phone'    => ['required', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $phone = Phone::normalize($data['phone']);

        if (!$phone) {
            throw ValidationException::withMessages(['phone' => self::PHONE_HELP]);
        }

        if (User::withTrashed()->where('phone', $phone)->exists()) {
            throw ValidationException::withMessages(['phone' => 'This phone number is already registered.']);
        }

        $student = null;

        for ($attempt = 0; $attempt < 8 && !$student; $attempt++) {
            $candidate = new User([
                'name'     => $data['name'],
                'phone'    => $phone,
                'password' => $data['password'],
                'role'     => User::ROLE_STUDENT,
                'status'   => 'active',
            ]);
            $candidate->student_id = StudentId::generate();

            try {
                $candidate->save();
                $student = $candidate;
            } catch (QueryException $e) {
                if (str_contains($e->getMessage(), 'users_phone_unique')) {
                    throw ValidationException::withMessages(['phone' => 'This phone number is already registered.']);
                }

                // a Student ID collision is retried with a new number; anything else is a real error
                if (!str_contains($e->getMessage(), 'users_student_id_unique')) {
                    throw $e;
                }
            }
        }

        abort_unless($student, 500, 'The account could not be created. Please try again.');

        Auth::login($student);
        $request->session()->regenerate();
        $student->forceFill(['last_login_at' => now()])->save();

        \App\Support\StudentSession::claim($student, $request);
        Activity::log('student.registered', 'Registered with Student ID ' . $student->student_id . '.', $student, [], $student);

        return redirect()->route('student.welcome');
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('student.entry');
        }

        return view('student.auth.login');
    }

    public function login(Request $request)
    {
        $input = $request->validate([
            'student_id' => ['required', 'string', 'max:255'],
            'password'   => ['required', 'string'],
        ]);

        $identifier = trim($input['student_id']);
        $isEmail = str_contains($identifier, '@');
        $key = 'student|' . Str::lower($identifier) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withInput($request->only('student_id'))
                ->withErrors(['student_id' => 'Too many attempts. Please try again in ' . RateLimiter::availableIn($key) . ' seconds.']);
        }

        if ($isEmail) {
            // accounts made before phone registration can still use their email until they add a phone number
            $where = ['email' => $identifier];
            $scope = fn ($query) => $query->where('role', User::ROLE_STUDENT)->whereNull('phone');
        } else {
            $where = ['student_id' => StudentId::clean($identifier)];
            $scope = fn ($query) => $query->where('role', User::ROLE_STUDENT);
        }

        $ok = Auth::attempt($where + ['password' => $input['password'], 'status' => 'active', $scope]);

        if (!$ok) {
            RateLimiter::hit($key, 60);

            // tell people with the right password why they cannot get in
            $candidate = User::where('role', User::ROLE_STUDENT)->where(array_key_first($where), reset($where))->first();

            if ($candidate && Hash::check($input['password'], $candidate->password) && !$candidate->isActive()) {
                return back()->withInput($request->only('student_id'))
                    ->withErrors(['student_id' => 'Your account is ' . $candidate->status . '. Please contact the administrator.']);
            }

            return back()->withInput($request->only('student_id'))
                ->withErrors(['student_id' => 'The Student ID or password is not correct.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        $student = Auth::user();
        $student->forceFill(['last_login_at' => now()])->save();
        \App\Support\StudentSession::claim($student, $request);
        Activity::log('student.login', 'Signed in.', $student);

        // an old account signing in by email is shown its new Student ID and asked to add a phone number
        return $isEmail
            ? redirect()->route('student.welcome')
            : redirect()->intended(route('student.dashboard'));
    }

    public function logout(Request $request)
    {
        \App\Support\StudentSession::release(Auth::user(), $request);
        Activity::log('student.logout', 'Signed out.');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('student.login');
    }

    public function showForgot()
    {
        return view('student.auth.forgot');
    }

    // Always answers the same way, so nobody can find out which accounts exist.
    public function sendReset(Request $request)
    {
        $data = $request->validate(['identifier' => ['required', 'string', 'max:255']]);
        $identifier = trim($data['identifier']);
        $key = 'reset|' . Str::lower($identifier) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withInput($request->only('identifier'))
                ->withErrors(['identifier' => 'Too many requests. Please try again in a few minutes.']);
        }

        RateLimiter::hit($key, 900);

        // only a verified recovery email (or the registered phone) can be used; old unverified emails never
        $student = StudentLookup::find($identifier, null, true, false);

        if ($student) {
            $this->sendResetCode($student);
        }

        return redirect()->route('student.reset')
            ->withInput(['identifier' => $identifier])
            ->with('success', 'If an account matches, a 6-digit code was sent to its verified recovery email, or to its registered phone number if there is no recovery email. The code works for 10 minutes.');
    }

    private function sendResetCode(User $student): void
    {
        $viaEmail = $student->recovery_email && $student->recovery_email_verified_at;
        $to = $viaEmail ? $student->recovery_email : $student->phone;

        if (!$to) {
            return;
        }

        $code = $this->codes->issue($student, 'reset', $to);

        if ($code === null) {
            return;
        }

        $text = 'Your ' . config('app.name') . ' password reset code is ' . $code . '. It expires in 10 minutes. If you did not ask for it, ignore this message.';

        try {
            if ($viaEmail) {
                Mail::raw($text, fn ($message) => $message->to($to)->subject('Your password reset code'));
            } else {
                Sms::send($to, $text);
            }
        } catch (\Throwable $e) {
            report($e);
        }

        Activity::log('student.reset_requested', 'Password reset code sent by ' . ($viaEmail ? 'email' : 'phone') . '.', $student, [], $student);
    }

    public function showReset()
    {
        return view('student.auth.reset');
    }

    public function reset(Request $request)
    {
        $data = $request->validate([
            'identifier' => ['required', 'string', 'max:255'],
            'code'       => ['required', 'digits:6'],
            'password'   => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $student = StudentLookup::find($data['identifier'], null, true, false);

        if (!$student || $this->codes->check($student, 'reset', $data['code']) === null) {
            return back()->withInput($request->only('identifier'))
                ->withErrors(['code' => 'This code is not correct or has expired. Request a new one.']);
        }

        $student->password = $data['password'];
        $student->save();
        $student->forgetSessions();

        Activity::log('student.password_reset_done', 'Password reset with a verification code.', $student, [], $student);

        return redirect()->route('student.login')
            ->with('success', 'Your password was changed. Your Student ID is ' . $student->student_id . '. You can sign in now.');
    }
}