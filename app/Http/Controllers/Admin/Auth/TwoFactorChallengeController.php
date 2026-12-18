<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\Auth\TwoFactor;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

final class TwoFactorChallengeController extends Controller
{
    private const WINDOW_SECONDS = 300;

    private const MAX_ATTEMPTS = 5;

    public function show(Request $request): View|RedirectResponse
    {
        return $this->pendingUser($request) ? view('admin.auth.two-factor-challenge') : redirect()->route('admin.login');
    }

    public function store(Request $request, TwoFactor $twoFactor): RedirectResponse
    {
        $user = $this->pendingUser($request);
        if (! $user) {
            return redirect()->route('admin.login')->with('status', 'Your sign-in session expired. Please sign in again.');
        }

        $request->validate(['code' => ['nullable', 'string', 'max:20'], 'recovery_code' => ['nullable', 'string', 'max:20']]);
        $key = 'admin-2fa|'.$user->getKey();
        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $request->session()->forget('admin.2fa');
            AuditLog::record('auth.2fa_locked', $user);

            return redirect()->route('admin.login')->withErrors(['email' => 'Too many verification attempts. Please sign in again later.']);
        }

        $valid = $request->filled('recovery_code')
            ? $twoFactor->useRecoveryCode($user, $request->string('recovery_code')->toString())
            : $twoFactor->verify($user, (string) $user->two_factor_secret, $request->string('code')->toString());

        if (! $valid) {
            RateLimiter::hit($key, self::WINDOW_SECONDS);
            AuditLog::record('auth.2fa_failed', $user);

            throw ValidationException::withMessages(['code' => 'The verification code is not valid.']);
        }

        RateLimiter::clear($key);
        $remember = (bool) $request->session()->pull('admin.2fa')['remember'];
        if ($request->filled('recovery_code')) {
            AuditLog::record('auth.recovery_code_used', $user);
        }

        return LoginController::completeLogin($request, $user, $remember);
    }

    private function pendingUser(Request $request): ?User
    {
        $pending = $request->session()->get('admin.2fa');
        if (! is_array($pending) || now()->timestamp - (int) $pending['at'] > self::WINDOW_SECONDS) {
            return null;
        }
        $user = User::find($pending['id']);

        return $user && $user->is_active && $user->hasTwoFactorEnabled() ? $user : null;
    }
}
