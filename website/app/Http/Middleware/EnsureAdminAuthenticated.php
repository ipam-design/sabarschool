<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAuthenticated
{
    private const LAST_SEEN_KEY = 'admin.last_seen';

    public function handle(Request $request, Closure $next): Response
    {
        // TEMPORARY bypass requested for local development. Remove this block
        // and set ADMIN_AUTH_BYPASS=false once email/OTP delivery is sorted out.
        if (config('admin.auth_bypass')) {
            return $next($request);
        }

        if (! Auth::guard('admin')->check()) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Unauthenticated.'], 401)
                : redirect()->guest(route('admin.login'));
        }

        // Idle timeout is tracked server-side as well as via the cookie lifetime,
        // so a stolen cookie cannot outlive the inactivity window.
        $timeout = max(1, (int) config('admin.idle_timeout', 15)) * 60;
        $lastSeen = (int) $request->session()->get(self::LAST_SEEN_KEY, 0);

        if ($lastSeen + $timeout <= now()->timestamp) {
            Auth::guard('admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')->withErrors([
                'login' => 'Sesi admin berakhir karena tidak ada aktivitas selama 15 menit. Silakan masuk kembali.',
            ]);
        }

        // Sliding window: any request inside the window extends the session.
        $request->session()->put(self::LAST_SEEN_KEY, now()->timestamp);

        return $next($request);
    }
}
