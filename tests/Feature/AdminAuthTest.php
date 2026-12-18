<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use App\Services\Auth\TwoFactor;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use PragmaRX\Google2FA\Google2FA;
use Tests\Concerns\CreatesAdministrators;
use Tests\TestCase;

final class AdminAuthTest extends TestCase
{
    use CreatesAdministrators;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk()->assertSee('Sign in');
    }

    public function test_administrator_can_sign_in_and_session_is_regenerated(): void
    {
        $admin = $this->admin();
        $this->get('/admin/login');
        $before = session()->getId();

        $this->post('/admin/login', ['email' => strtoupper($admin->email), 'password' => self::PASSWORD])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($admin);
        $this->assertNotSame($before, session()->getId());
        $this->assertNotNull($admin->fresh()->last_login_at);
        $this->assertDatabaseHas('audit_logs', ['action' => 'auth.login', 'user_id' => $admin->id]);
    }

    public function test_wrong_password_and_unknown_email_get_the_same_message(): void
    {
        $admin = $this->admin();

        $message = 'These credentials do not match an active account.';
        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'nope'])->assertSessionHasErrors(['email' => $message]);
        $this->post('/admin/login', ['email' => 'nobody@example.test', 'password' => 'nope'])->assertSessionHasErrors(['email' => $message]);

        $this->assertGuest();
        $this->assertSame(2, AuditLog::where('action', 'auth.failed')->count());
    }

    public function test_inactive_or_roleless_accounts_cannot_sign_in(): void
    {
        $inactive = $this->admin();
        $inactive->forceFill(['is_active' => false])->save();
        $roleless = User::factory()->create(['password' => self::PASSWORD]);

        $this->post('/admin/login', ['email' => $inactive->email, 'password' => self::PASSWORD])->assertSessionHasErrors('email');
        $this->post('/admin/login', ['email' => $roleless->email, 'password' => self::PASSWORD])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_is_locked_after_repeated_failures(): void
    {
        $admin = $this->admin();
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => $admin->email, 'password' => 'wrong']);
        }

        $this->post('/admin/login', ['email' => $admin->email, 'password' => self::PASSWORD])
            ->assertSessionHasErrors(['email' => 'Too many sign-in attempts. Please try again in 5 minute(s).']);
        $this->assertGuest();
    }

    public function test_deactivated_administrator_is_signed_out_on_next_request(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->get('/admin')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        $admin->forceFill(['is_active' => false])->save();
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_idle_sessions_expire(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->withSession(['admin.last_activity' => now()->subHours(2)->timestamp])
            ->get('/admin')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_logout_invalidates_session(): void
    {
        $this->actingAs($this->admin())->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_password_reset_does_not_reveal_accounts_and_works_end_to_end(): void
    {
        Notification::fake();
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class); // route limits are covered separately
        $admin = $this->admin();

        $this->post('/admin/forgot-password', ['email' => $admin->email]);
        $known = session('status');
        $this->post('/admin/forgot-password', ['email' => 'ghost@example.test']);
        $unknown = session('status');
        $this->assertSame($known, $unknown);

        $token = null;
        Notification::assertSentTo($admin, ResetPassword::class, function ($n) use (&$token) {
            $token = $n->token;

            return str_contains($n->toMail(User::first())->actionUrl, '/admin/reset-password/');
        });

        $this->post('/admin/reset-password', ['token' => $token, 'email' => $admin->email, 'password' => 'Weak', 'password_confirmation' => 'Weak'])
            ->assertSessionHasErrors('password');
        $this->post('/admin/reset-password', ['token' => $token, 'email' => $admin->email, 'password' => 'New-Secure-Pass-2026!', 'password_confirmation' => 'New-Secure-Pass-2026!'])
            ->assertRedirect('/admin/login');

        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'New-Secure-Pass-2026!'])->assertRedirect('/admin');
    }

    public function test_invalid_reset_token_is_refused(): void
    {
        $admin = $this->admin();
        $this->post('/admin/reset-password', ['token' => 'forged', 'email' => $admin->email, 'password' => 'New-Secure-Pass-2026!', 'password_confirmation' => 'New-Secure-Pass-2026!'])
            ->assertSessionHasErrors('email');
    }

    public function test_two_factor_setup_challenge_and_replay_protection(): void
    {
        $admin = $this->admin();
        $engine = new Google2FA;

        // Enrol.
        $this->actingAs($admin)->post('/admin/account/two-factor')->assertRedirect();
        $secret = session('admin.2fa_setup');
        $this->post('/admin/account/two-factor/confirm', ['code' => $engine->getCurrentOtp($secret)])->assertSessionHas('admin.recovery_codes');
        $this->assertTrue($admin->fresh()->hasTwoFactorEnabled());
        $this->post('/admin/logout');
        cache()->flush();

        // Password alone is not enough.
        $this->post('/admin/login', ['email' => $admin->email, 'password' => self::PASSWORD])->assertRedirect('/admin/two-factor');
        $this->assertGuest();

        $this->post('/admin/two-factor', ['code' => '000000'])->assertSessionHasErrors('code');
        $code = $engine->getCurrentOtp($secret);
        $this->post('/admin/two-factor', ['code' => $code])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);

        // The same code cannot be replayed in a new sign-in.
        $this->post('/admin/logout');
        $this->post('/admin/login', ['email' => $admin->email, 'password' => self::PASSWORD]);
        $this->post('/admin/two-factor', ['code' => $code])->assertSessionHasErrors('code');
    }

    public function test_recovery_codes_work_once(): void
    {
        $admin = $this->admin();
        $codes = app(TwoFactor::class)->generateRecoveryCodes();
        $admin->forceFill(['two_factor_secret' => 'JBSWY3DPEHPK3PXPJBSWY3DPEHPK3PXP', 'two_factor_recovery_codes' => $codes, 'two_factor_confirmed_at' => now()])->save();

        $this->post('/admin/login', ['email' => $admin->email, 'password' => self::PASSWORD]);
        $this->post('/admin/two-factor', ['recovery_code' => strtolower($codes[0])])->assertRedirect('/admin');
        $this->assertCount(7, $admin->fresh()->two_factor_recovery_codes);

        $this->post('/admin/logout');
        $this->post('/admin/login', ['email' => $admin->email, 'password' => self::PASSWORD]);
        $this->post('/admin/two-factor', ['recovery_code' => $codes[0]])->assertSessionHasErrors('code');
    }

    public function test_password_change_requires_current_password_and_strong_new_password(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->put('/admin/account/password', ['current_password' => 'wrong', 'password' => 'New-Secure-Pass-2026!', 'password_confirmation' => 'New-Secure-Pass-2026!'])
            ->assertSessionHasErrors('current_password');
        $this->put('/admin/account/password', ['current_password' => self::PASSWORD, 'password' => 'short', 'password_confirmation' => 'short'])
            ->assertSessionHasErrors('password');
        $this->put('/admin/account/password', ['current_password' => self::PASSWORD, 'password' => 'New-Secure-Pass-2026!', 'password_confirmation' => 'New-Secure-Pass-2026!'])
            ->assertSessionHasNoErrors();
    }

    public function test_password_reset_requests_are_rate_limited(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $this->post('/admin/forgot-password', ['email' => 'someone@example.test'])->assertRedirect();
        }
        $this->post('/admin/forgot-password', ['email' => 'someone@example.test'])->assertStatus(429);
    }

    public function test_create_admin_command(): void
    {
        $this->artisan('ravhold:create-admin')
            ->expectsQuestion('Full name', 'Office Manager')
            ->expectsQuestion('Email address', 'Office@Example.test')
            ->expectsQuestion('Role', 'super-admin')
            ->expectsQuestion('Password (min. 14 characters, mixed case, numbers and symbols)', 'Strong-Pass-2026!x')
            ->expectsQuestion('Confirm password', 'Strong-Pass-2026!x')
            ->assertSuccessful();

        $user = User::where('email', 'office@example.test')->sole();
        $this->assertTrue($user->isSuperAdmin());
    }
}
