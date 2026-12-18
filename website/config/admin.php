<?php

return [
    // Authentication is DB-backed. This value is only used to seed the first admin.
    'seed_email' => env('ADMIN_EMAIL', 'admin@topkids.sch.id'),
    'otp_ttl' => (int) env('ADMIN_OTP_TTL', 120),
    'otp_resend_cooldown' => (int) env('ADMIN_OTP_RESEND_COOLDOWN', 60),
    'idle_timeout' => (int) env('ADMIN_IDLE_TIMEOUT', 15),

    // TEMPORARY: when true, all /admin pages are reachable without login.
    // Set ADMIN_AUTH_BYPASS=false in .env to restore the authentication guard.
    'auth_bypass' => (bool) env('ADMIN_AUTH_BYPASS', false),
];
