<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Services\Auth\TwoFactor;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

/**
 * The signed-in administrator's own security settings: password, two-factor
 * authentication and other active sessions.
 */
final class AccountSecurityController extends Controller
{
    public function show(Request $request, TwoFactor $twoFactor): View
    {
        $user = $request->user();
        $pendingSecret = $request->session()->get('admin.2fa_setup');

        return view('admin.account.security', [
            'user' => $user,
            'qr' => $pendingSecret ? $twoFactor->qrSvg($user, $pendingSecret) : null,
            'pendingSecret' => $pendingSecret,
            'recoveryCodes' => $request->session()->get('admin.recovery_codes'),
            'sessions' => DB::table('sessions')->where('user_id', $user->getKey())->orderByDesc('last_activity')->get(),
            'currentSession' => $request->session()->getId(),
        ]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);
        $user = $request->user();
        $user->forceFill(['password' => $request->string('password')->toString()])->save();
        $request->session()->regenerate();
        DB::table('sessions')->where('user_id', $user->getKey())->where('id', '!=', $request->session()->getId())->delete();
        AuditLog::record('account.password_changed', $user);

        return back()->with('status', 'Password updated. Other sessions have been signed out.');
    }

    public function startTwoFactor(Request $request, TwoFactor $twoFactor): RedirectResponse
    {
        $request->session()->put('admin.2fa_setup', $twoFactor->generateSecret());

        return back();
    }

    public function confirmTwoFactor(Request $request, TwoFactor $twoFactor): RedirectResponse
    {
        $request->validate(['code' => ['required', 'string', 'max:10']]);
        $secret = $request->session()->get('admin.2fa_setup');
        $user = $request->user();

        if (! $secret || ! $twoFactor->verify($user, $secret, $request->string('code')->toString())) {
            return back()->withErrors(['code' => 'The code is not valid. Check the time on your device and try again.']);
        }

        $codes = $twoFactor->generateRecoveryCodes();
        $user->forceFill(['two_factor_secret' => $secret, 'two_factor_recovery_codes' => $codes, 'two_factor_confirmed_at' => now()])->save();
        $request->session()->forget('admin.2fa_setup');
        $request->session()->flash('admin.recovery_codes', $codes);
        AuditLog::record('account.2fa_enabled', $user);

        return back()->with('status', 'Two-factor authentication is now on. Store your recovery codes safely.');
    }

    public function disableTwoFactor(Request $request): RedirectResponse
    {
        $request->validate(['current_password' => ['required', 'current_password']]);
        $user = $request->user();
        $user->forceFill(['two_factor_secret' => null, 'two_factor_recovery_codes' => null, 'two_factor_confirmed_at' => null])->save();
        AuditLog::record('account.2fa_disabled', $user);

        return back()->with('status', 'Two-factor authentication has been turned off.');
    }

    public function destroyOtherSessions(Request $request): RedirectResponse
    {
        $request->validate(['current_password' => ['required', 'current_password']]);
        DB::table('sessions')->where('user_id', $request->user()->getKey())->where('id', '!=', $request->session()->getId())->delete();
        AuditLog::record('account.sessions_cleared', $request->user());

        return back()->with('status', 'All other sessions have been signed out.');
    }
}
