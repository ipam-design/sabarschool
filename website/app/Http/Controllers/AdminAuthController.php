<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    private const OTP_KEY = 'admin.otp';
    private const LAST_SEEN_KEY = 'admin.last_seen';

    public function showLogin(Request $request): View
    {
        $mailFailed = false;
        if (! $request->session()->has(self::OTP_KEY)) {
            $mailFailed = ! $this->issueOtp($request);
        }

        return view('pages.admin-login', [
            'adminEmail' => (string) config('admin.seed_email'),
            'otpExpiresIn' => $this->otpSecondsRemaining($request),
            'mailFailed' => $mailFailed,
        ]);
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $key = $this->throttleKey($request, 'otp');
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['otp' => 'Terlalu banyak permintaan token. Coba lagi nanti.']);
        }
        RateLimiter::hit($key, (int) config('admin.otp_resend_cooldown', 60));
        if (! $this->issueOtp($request)) {
            return back()->withErrors(['otp' => 'Gagal mengirim token ke email. Periksa pengaturan email server.']);
        }

        return redirect()->route('admin.login')->with('status', 'Token keamanan telah dikirim ke email admin.');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
            'otp' => ['required', 'digits:6'],
        ]);
        $failure = back()->withInput($request->only('email'))->withErrors([
            'login' => 'Login error, mismatch email and password or token',
        ]);
        $key = $this->throttleKey($request, 'login');

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withInput($request->only('email'))->withErrors([
                'login' => 'Terlalu banyak percobaan login. Coba lagi dalam '.RateLimiter::availableIn($key).' detik.',
            ]);
        }

        $user = User::query()->where('email', $credentials['email'])->where('is_admin', true)->first();
        $passwordOk = $user && Hash::check($credentials['password'], $user->password);
        $otpOk = $this->otpMatches($request, $credentials['otp']);

        if (! $user || ! $passwordOk || ! $otpOk) {
            RateLimiter::hit($key, 60);
            return $failure;
        }

        RateLimiter::clear($key);
        $request->session()->forget([self::OTP_KEY, 'admin.otp.sent_at']);
        Auth::guard('admin')->login($user, false);
        $request->session()->regenerate();
        $request->session()->put(self::LAST_SEEN_KEY, now()->timestamp);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('status', 'Anda telah keluar dari admin panel.');
    }

    public function showForgotPassword(): View
    {
        return view('pages.admin-forgot-password');
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email', 'max:255']]);
        $key = $this->throttleKey($request, 'reset');
        $generic = redirect()->route('admin.login')->with(
            'status', 'Jika email terdaftar, link reset password telah dikirim ke kotak masuk admin.'
        );

        if (RateLimiter::tooManyAttempts($key, 3)) {
            return back()->withErrors(['email' => 'Terlalu banyak permintaan reset. Coba lagi nanti.']);
        }
        RateLimiter::hit($key, 3600);

        $user = User::query()->where('email', $request->string('email'))->where('is_admin', true)->first();
        if ($user) {
            $status = Password::broker('admins')->sendResetLink(['email' => $user->email], function ($user, string $token): void {
                $user->sendPasswordResetNotification($token);
            });
            // Keep the response generic for both valid and unknown addresses.
            if ($status === Password::RESET_THROTTLED) {
                return $generic;
            }
        }

        return $generic;
    }

    public function showResetPassword(Request $request, string $token): View
    {
        return view('pages.admin-reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', 'min:12'],
        ]);
        $key = $this->throttleKey($request, 'reset-confirm');
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['email' => 'Terlalu banyak percobaan reset.']);
        }
        RateLimiter::hit($key, 3600);

        $status = Password::broker('admins')->reset($data, function (User $user, string $password): void {
            $user->forceFill(['password' => Hash::make($password)])->save();
        });

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withErrors(['email' => 'Link reset tidak valid atau sudah kedaluwarsa.']);
        }

        RateLimiter::clear($key);

        return redirect()->route('admin.login')->with('status', 'Password berhasil diperbarui. Silakan masuk.');
    }

    private function issueOtp(Request $request): bool
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $ttl = max(30, (int) config('admin.otp_ttl', 120));
        try {
            Mail::raw("Kode OTP login admin SABAR: {$code}\n\nBerlaku {$ttl} detik.", function ($message): void {
                $message->to((string) config('admin.seed_email'))->subject('SABAR — Token keamanan admin');
            });
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Admin OTP mail failed: '.$e->getMessage());
            return false;
        }

        $request->session()->put(self::OTP_KEY, [
            'code' => $code,
            'expires_at' => now()->addSeconds($ttl)->timestamp,
        ]);
        $request->session()->put('admin.otp.sent_at', now()->timestamp);

        return true;
    }

    private function otpMatches(Request $request, string $given): bool
    {
        $stored = $request->session()->get(self::OTP_KEY);
        return is_array($stored) && isset($stored['code'], $stored['expires_at'])
            && now()->timestamp <= (int) $stored['expires_at']
            && hash_equals((string) $stored['code'], $given);
    }

    private function otpSecondsRemaining(Request $request): int
    {
        return max(0, (int) data_get($request->session()->get(self::OTP_KEY), 'expires_at', 0) - now()->timestamp);
    }

    private function throttleKey(Request $request, string $action): string
    {
        return Str::transliterate(Str::lower($action.'|'.$request->ip().'|'.$request->string('email')));
    }
}
