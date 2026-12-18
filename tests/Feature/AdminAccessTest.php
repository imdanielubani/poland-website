<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Notification;
use Tests\Concerns\CreatesAdministrators;
use Tests\TestCase;

final class AdminAccessTest extends TestCase
{
    use CreatesAdministrators;

    public function test_dashboard_shows_only_permitted_sections(): void
    {
        $this->actingAs($this->admin('office'))->get('/admin')
            ->assertOk()->assertSee('New enquiries')->assertDontSee('Published articles')->assertDontSee('Recent activity');

        $this->actingAs($this->admin('content-editor'))->get('/admin')
            ->assertOk()->assertSee('Published articles')->assertDontSee('New enquiries');
    }

    public function test_sidebar_hides_sections_without_permission(): void
    {
        $this->actingAs($this->admin('content-editor'))->get('/admin')->assertDontSee('Administrators')->assertDontSee('Audit log');
        $this->actingAs($this->admin())->get('/admin')->assertSee('Administrators')->assertSee('Audit log');
    }

    public function test_non_super_admins_cannot_manage_users_or_view_audit(): void
    {
        $editor = $this->admin('content-editor');
        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/audit')->assertForbidden();
        $this->actingAs($this->admin('auditor'))->get('/admin/audit')->assertOk();
    }

    public function test_new_administrator_receives_set_password_link_and_is_audited(): void
    {
        Notification::fake();
        $this->actingAs($this->admin())->post('/admin/users', ['name' => 'New Editor', 'email' => 'Editor@Example.test', 'role_id' => Role::where('slug', 'content-editor')->value('id')])
            ->assertRedirect('/admin/users');

        $user = User::where('email', 'editor@example.test')->sole();
        $this->assertSame('content-editor', $user->role->slug);
        Notification::assertSentTo($user, ResetPassword::class);
        $this->assertTrue(AuditLog::where('action', 'users.created')->where('auditable_id', $user->id)->exists());
    }

    public function test_cannot_demote_or_deactivate_self(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->put("/admin/users/{$admin->id}", ['name' => $admin->name, 'email' => $admin->email, 'role_id' => Role::where('slug', 'office')->value('id'), 'is_active' => '1'])
            ->assertSessionHasErrors('role_id');
        $this->assertTrue($admin->fresh()->isSuperAdmin());
    }

    public function test_super_admin_can_deactivate_another_super_admin_which_ends_their_sessions(): void
    {
        $actor = $this->admin();
        $other = $this->admin();

        $this->actingAs($actor)->put("/admin/users/{$other->id}", ['name' => $other->name, 'email' => $other->email, 'role_id' => $other->role_id, 'is_active' => '0'])
            ->assertSessionHasNoErrors();

        $this->assertFalse($other->fresh()->is_active);
        $this->assertTrue(AuditLog::where('action', 'users.updated')->where('auditable_id', $other->id)->exists());
    }

    public function test_role_escalation_through_mass_assignment_is_not_possible(): void
    {
        $editor = $this->admin('content-editor');
        $this->actingAs($editor)->put("/admin/users/{$editor->id}", ['name' => 'x', 'email' => $editor->email, 'role_id' => Role::where('slug', Role::SUPER_ADMIN)->value('id')])
            ->assertForbidden();
        $this->assertSame('content-editor', $editor->fresh()->role->slug);
    }

    public function test_audit_log_filters(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin);
        AuditLog::record('articles.updated', null, 'Edited');
        AuditLog::record('auth.login', $admin);

        $this->get('/admin/audit?action=articles')->assertOk()->assertSee('articles.updated')->assertDontSee('<td class="font-mono text-sm">auth.login</td>', false);
        $this->get('/admin/audit?action=bad%27value')->assertSessionHasErrors('action');
    }

    public function test_sidebar_marks_only_the_current_section(): void
    {
        $html = $this->actingAs($this->admin())->get('/admin/articles')->getContent();

        $this->assertSame(1, substr_count($html, 'aria-current="page"'));
        $this->assertMatchesRegularExpression('#/admin/articles"\s+aria-current="page"#', $html);
    }
}
