<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;

final class PasswordResetController extends Controller
{
    private const SENT_MESSAGE = 'If an active account exists for that address, a reset link has been sent. The link expires in 60 minutes.';

    public function request(): View
    {
        return view('admin.auth.forgot-password');
    }

    /** Always returns the same message so account existence cannot be probed. */
    public function email(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'string', 'email', 'max:190']]);
        $email = mb_strtolower($request->string('email')->toString());

        $user = User::where('email', $email)->first();
        if ($user && $user->is_active) {
            Password::sendResetLink(['email' => $email]);
            AuditLog::record('auth.reset_requested', $user);
        }

        return back()->with('status', self::SENT_MESSAGE);
    }

    public function edit(Request $request, string $token): View
    {
        return view('admin.auth.reset-password', ['token' => $token, 'email' => $request->string('email')->toString()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'max:190'],
            'password' => ['required', 'confirmed', PasswordRule::defaults()],
        ]);

        $status = Password::reset(
            ['email' => mb_strtolower($request->string('email')->toString())] + $request->only('password', 'password_confirmation', 'token'),
            function (User $user, string $password): void {
                $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
                // Sign out every other session of this account.
                \DB::table('sessions')->where('user_id', $user->getKey())->delete();
                event(new PasswordReset($user));
                AuditLog::record('auth.password_reset', $user);
            },
        );

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages(['email' => 'This reset link is invalid or has expired. Please request a new one.']);
        }

        return redirect()->route('admin.login')->with('status', 'Your password has been reset. Please sign in.');
    }
}
