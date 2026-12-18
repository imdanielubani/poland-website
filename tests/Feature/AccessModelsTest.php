<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Enquiry;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class AccessModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_permissions_follow_the_role_and_active_flag(): void
    {
        $role = Role::create(['slug' => 'editor', 'name' => 'Editor']);
        $role->permissions()->attach(Permission::create(['slug' => 'articles.manage', 'name' => 'Manage articles']));
        $user = User::factory()->create();
        $user->role()->associate($role)->save();

        $this->assertTrue($user->fresh()->hasPermission('articles.manage'));
        $this->assertFalse($user->fresh()->hasPermission('users.manage'));

        $user->forceFill(['is_active' => false])->save();
        $this->assertFalse($user->fresh()->hasPermission('articles.manage'));
    }

    public function test_super_admin_has_every_permission(): void
    {
        $user = User::factory()->create();
        $user->role()->associate(Role::create(['slug' => Role::SUPER_ADMIN, 'name' => 'Super administrator']))->save();

        $this->assertTrue($user->fresh()->hasPermission('anything.at.all'));
    }

    public function test_role_and_two_factor_columns_cannot_be_mass_assigned(): void
    {
        $user = new User(['name' => 'x', 'email' => 'x@example.test', 'password' => 'secret-pass', 'role_id' => 1, 'is_active' => false]);

        $this->assertNull($user->role_id);
        $this->assertNull($user->getAttributes()['is_active'] ?? null);
    }

    public function test_enquiry_status_cannot_be_set_through_mass_assignment(): void
    {
        $enquiry = new Enquiry(['full_name' => 'A', 'status' => 'closed', 'reference' => 'X']);

        $this->assertNull($enquiry->status);
        $this->assertNull($enquiry->reference);
    }

    public function test_audit_log_records_actor_subject_and_request_context(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $log = AuditLog::record('test.action', $user, 'Did something', ['fields' => ['name']]);

        $this->assertSame($user->id, $log->user_id);
        $this->assertSame(User::class, $log->auditable_type);
        $this->assertSame(['fields' => ['name']], $log->properties);
    }

    public function test_two_factor_secret_is_encrypted_at_rest(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['two_factor_secret' => 'JBSWY3DPEHPK3PXP'])->save();

        $raw = \DB::table('users')->where('id', $user->id)->value('two_factor_secret');
        $this->assertNotSame('JBSWY3DPEHPK3PXP', $raw);
        $this->assertSame('JBSWY3DPEHPK3PXP', $user->fresh()->two_factor_secret);
    }
}
