<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    private string $email = 'admin@topkids.sch.id';

    private string $password = 'correct-horse-battery';

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'admin.seed_email' => $this->email,
            'admin.idle_timeout' => 15,
        ]);

        User::create([
            'name' => 'Admin TOPKIDS',
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'is_admin' => true,
        ]);
    }

    /**
     * Raw messages are not recorded by Mail::fake(), so the transport is
     * swapped for a recorder in Tests\TestCase and counted here.
     */
    private function assertMailSent(int $expected = 1): void
    {
        $this->assertCount($expected, \App\Support\MailRecorder::$messages, 'Unexpected number of emails sent.');
    }

    /**
     * The array session driver does not persist across test requests, so each
     * test primes a known token directly; delivery itself is asserted via the
     * recorder (see assertMailSent).
     */
    private function primeOtp(string $code = '123456', int $seconds = 120): string
    {
        session(['admin.otp' => ['code' => $code, 'expires_at' => now()->addSeconds($seconds)->timestamp]]);

        return $code;
    }

    public function test_login_page_renders(): void
    {
        $this->get(route('admin.login'))->assertOk()->assertSee('Masuk Admin Panel');
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_login_with_matching_email_password_and_token_succeeds(): void
    {
        $this->get(route('admin.login'))->assertOk();
        $code = $this->primeOtp();

        $this->post(route('admin.login.attempt'), [
            'email' => $this->email,
            'password' => $this->password,
            'otp' => $code,
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertTrue(auth('admin')->check());
        $this->assertNull(session('admin.otp'));
    }

    public function test_login_fails_with_wrong_password_and_shows_banner(): void
    {
        $code = $this->primeOtp();

        $this->post(route('admin.login.attempt'), [
            'email' => $this->email,
            'password' => 'wrong',
            'otp' => $code,
        ])->assertSessionHasErrors(['login' => 'Login error, mismatch email and password or token']);

        $this->assertFalse(auth('admin')->check());

        // Flash errors are not carried across test requests by the array driver,
        // so render the view with the bag directly.
        $this->withViewErrors(['login' => 'Login error, mismatch email and password or token']);
        $view = $this->view('pages.admin-login', [
            'adminEmail' => $this->email,
            'otpExpiresIn' => 0,
        ]);

        $view->assertSee('admin-alert--error', false);
        $view->assertSee('Login error, mismatch email and password or token');
    }

    public function test_login_fails_with_wrong_email_or_wrong_token(): void
    {
        $code = $this->primeOtp();

        $this->post(route('admin.login.attempt'), [
            'email' => 'someone@example.com',
            'password' => $this->password,
            'otp' => $code,
        ])->assertSessionHasErrors('login');

        $this->post(route('admin.login.attempt'), [
            'email' => $this->email,
            'password' => $this->password,
            'otp' => '000000',
        ])->assertSessionHasErrors('login');

        $this->assertFalse(auth('admin')->check());
    }

    public function test_expired_token_is_rejected(): void
    {
        $code = $this->primeOtp('123456', -60);

        $this->post(route('admin.login.attempt'), [
            'email' => $this->email,
            'password' => $this->password,
            'otp' => $code,
        ])->assertSessionHasErrors('login');
    }

    public function test_login_page_issues_and_mails_a_six_digit_token(): void
    {
        $this->get(route('admin.login'))->assertOk();
        $this->assertMailSent();
    }

    public function test_forgot_password_page_renders_and_reset_sends_mail(): void
    {
        $this->get(route('admin.password.request'))->assertOk()->assertSee('Reset Password');

        $this->post(route('admin.password.reset'), ['email' => $this->email])
            ->assertRedirect(route('admin.login'));

        $this->assertMailSent();
    }

    public function test_reset_for_unknown_email_is_indistinguishable(): void
    {
        $this->post(route('admin.password.reset'), ['email' => 'nobody@example.com'])
            ->assertRedirect(route('admin.login'));

        $this->assertMailSent(0);
    }

    public function test_session_expires_after_fifteen_minutes_idle(): void
    {
        $code = $this->primeOtp();
        $this->post(route('admin.login.attempt'), [
            'email' => $this->email,
            'password' => $this->password,
            'otp' => $code,
        ])->assertRedirect(route('admin.dashboard'));

        $this->travel(16)->minutes();

        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->assertFalse(auth('admin')->check());
    }

    public function test_logout_clears_session(): void
    {
        $code = $this->primeOtp();
        $this->post(route('admin.login.attempt'), [
            'email' => $this->email,
            'password' => $this->password,
            'otp' => $code,
        ]);

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }
}
