<?php

declare(strict_types=1);

namespace Tests\Concerns;

use App\Models\Role;
use App\Models\User;

trait CreatesAdministrators
{
    protected const PASSWORD = 'Correct-Horse-42!battery';

    protected function admin(string $role = Role::SUPER_ADMIN, array $attributes = []): User
    {
        $user = User::factory()->create(array_merge(['password' => self::PASSWORD], $attributes));
        $user->forceFill(['role_id' => Role::where('slug', $role)->value('id'), 'is_active' => true])->save();

        return $user->fresh();
    }
}
