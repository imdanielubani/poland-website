<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Administrator accounts. Passwords are never set by another person: new
 * accounts receive a set-password link. Accounts are deactivated, not deleted,
 * so the audit trail stays intact.
 */
final class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', ['users' => User::with('role')->orderBy('name')->paginate(25)]);
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new User, 'roles' => Role::orderBy('id')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $user = new User(['name' => $data['name'], 'email' => $data['email'], 'password' => Str::password(40)]);
        $user->forceFill(['role_id' => $data['role_id'], 'is_active' => true])->save();
        Password::sendResetLink(['email' => $user->email]);
        AuditLog::record('users.created', $user, null, ['role' => $user->role->slug]);

        return redirect()->route('admin.users.index')->with('status', "Account created. A link to set a password has been sent to {$user->email}.");
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', ['user' => $user, 'roles' => Role::orderBy('id')->get()]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validated($request, $user);
        $active = $request->boolean('is_active');
        $this->guardSelfAndLastSuperAdmin($request->user(), $user, (int) $data['role_id'], $active);

        $user->fill(['name' => $data['name'], 'email' => $data['email']]);
        $user->forceFill(['role_id' => $data['role_id'], 'is_active' => $active]);
        $changed = array_keys($user->getDirty());
        $user->save();

        if (! $active || in_array('role_id', $changed, true)) {
            DB::table('sessions')->where('user_id', $user->getKey())->delete(); // takes effect immediately
        }
        AuditLog::record('users.updated', $user, null, ['fields' => $changed]);

        return redirect()->route('admin.users.index')->with('status', 'Account updated.');
    }

    public function resetTwoFactor(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()->is($user), 403, 'Use your own security page.');
        $user->forceFill(['two_factor_secret' => null, 'two_factor_recovery_codes' => null, 'two_factor_confirmed_at' => null])->save();
        AuditLog::record('users.2fa_reset', $user);

        return back()->with('status', 'Two-factor authentication was reset for this account.');
    }

    /** @return array<string, mixed> */
    private function validated(Request $request, ?User $user = null): array
    {
        $request->merge(['email' => mb_strtolower((string) $request->input('email'))]);

        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190', Rule::unique('users', 'email')->ignore($user)],
            'role_id' => ['required', 'integer', Rule::exists('roles', 'id')],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    private function guardSelfAndLastSuperAdmin(User $actor, User $target, int $roleId, bool $active): void
    {
        $superId = Role::where('slug', Role::SUPER_ADMIN)->value('id');
        if ($actor->is($target) && (! $active || $roleId !== $target->role_id)) {
            throw ValidationException::withMessages(['role_id' => 'You cannot change your own role or deactivate your own account.']);
        }
        $losesSuper = $target->role_id === $superId && $target->is_active && ($roleId !== $superId || ! $active);
        if ($losesSuper && User::where('role_id', $superId)->where('is_active', true)->count() <= 1) {
            throw ValidationException::withMessages(['role_id' => 'At least one active super administrator is required.']);
        }
    }
}
