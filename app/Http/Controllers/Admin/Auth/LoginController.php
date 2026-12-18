<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LoginRequest;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

final class LoginController extends Controller
{
    private const GENERIC_FAILURE = 'These credentials do not match an active account.';

    public function show(): View
    {
        return view('admin.auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->ensureIsNotRateLimited();

        $credentials = $request->only('email', 'password');
        $credentials['email'] = mb_strtolower($credentials['email']);

        if (! Auth::validate($credentials)) {
            $request->hitRateLimiter();
            AuditLog::record('auth.failed', null, 'Failed sign-in attempt', ['email' => $credentials['email']]);

            throw ValidationException::withMessages(['email' => self::GENERIC_FAILURE]);
        }

        /** @var User $user */
        $user = Auth::getProvider()->retrieveByCredentials($credentials);
        if (! $user->is_active || $user->role_id === null) {
            $request->hitRateLimiter();
            AuditLog::record('auth.blocked', $user, 'Sign-in refused for inactive account');

            throw ValidationException::withMessages(['email' => self::GENERIC_FAILURE]);
        }

        $request->clearRateLimiter();

        // Accounts with two-factor authentication finish signing in on the challenge screen.
        if ($user->hasTwoFactorEnabled()) {
            $request->session()->regenerate();
            $request->session()->put('admin.2fa', ['id' => $user->getKey(), 'remember' => $request->boolean('remember'), 'at' => now()->timestamp]);

            return redirect()->route('admin.two-factor.challenge');
        }

        return $this->completeLogin($request, $user, $request->boolean('remember'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        AuditLog::record('auth.logout', $request->user());

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('status', 'You have been signed out.');
    }

    public static function completeLogin(Request $request, User $user, bool $remember): RedirectResponse
    {
        Auth::login($user, $remember);
        $request->session()->regenerate();
        $request->session()->put('admin.last_activity', now()->timestamp);

        $user->forceFill(['last_login_at' => now(), 'last_login_ip' => $request->ip()])->saveQuietly();
        AuditLog::record('auth.login', $user, 'Signed in');

        return redirect()->intended(route('admin.dashboard'));
    }
}
