<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;
use function Laravel\Prompts\select;
use function Laravel\Prompts\text;

final class CreateAdministrator extends Command
{
    protected $signature = 'ravhold:create-admin {--role=super-admin : Role slug for the new account}';

    protected $description = 'Create an administrator account interactively (credentials are never stored in code)';

    public function handle(): int
    {
        $roles = Role::orderBy('id')->pluck('name', 'slug')->all();
        if ($roles === []) {
            $this->error('No roles exist. Run: php artisan db:seed --class=RolesAndPermissionsSeeder');

            return self::FAILURE;
        }

        $name = text('Full name', required: true, validate: fn ($v) => mb_strlen($v) > 120 ? 'Too long.' : null);
        $email = mb_strtolower(text('Email address', required: true, validate: fn ($v) => filter_var($v, FILTER_VALIDATE_EMAIL) ? (User::where('email', mb_strtolower($v))->exists() ? 'An account with this email already exists.' : null) : 'Enter a valid email address.'));
        $role = array_key_exists((string) $this->option('role'), $roles) && $this->option('role') !== 'super-admin'
            ? (string) $this->option('role')
            : select('Role', $roles, default: 'super-admin');
        $secret = password('Password (min. '.config('admin.password_min').' characters, mixed case, numbers and symbols)', required: true);

        $validator = Validator::make(['password' => $secret], ['password' => [Password::defaults()]]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }
        if (password('Confirm password', required: true) !== $secret) {
            $this->error('Passwords do not match.');

            return self::FAILURE;
        }

        $user = new User(['name' => $name, 'email' => $email, 'password' => $secret]);
        $user->forceFill(['role_id' => Role::where('slug', $role)->value('id'), 'is_active' => true, 'email_verified_at' => now()])->save();
        AuditLog::record('users.created', $user, 'Created from the command line', ['role' => $role]);

        $this->info("Administrator {$email} created with role {$roles[$role]}. Enable two-factor authentication after the first sign-in.");

        return self::SUCCESS;
    }
}
