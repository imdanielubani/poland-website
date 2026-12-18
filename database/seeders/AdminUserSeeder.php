<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Creates the first super administrator from environment variables, if provided.
 * Credentials are never hard-coded; prefer `php artisan ravhold:create-admin`.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password || app()->environment('testing')) {
            $this->command?->info('AdminUserSeeder skipped: set ADMIN_EMAIL and ADMIN_PASSWORD, or run php artisan ravhold:create-admin.');

            return;
        }

        if (strlen($password) < 14) {
            $this->command?->error('ADMIN_PASSWORD must be at least 14 characters.');

            return;
        }

        $user = User::firstOrNew(['email' => $email]);
        if (! $user->exists) {
            $user->fill(['name' => env('ADMIN_NAME', 'Administrator'), 'password' => $password]);
        }
        $user->forceFill(['role_id' => Role::where('slug', Role::SUPER_ADMIN)->value('id'), 'is_active' => true])->save();
    }
}
