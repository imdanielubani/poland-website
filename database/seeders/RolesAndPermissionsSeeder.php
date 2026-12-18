<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolesAndPermissionsSeeder extends Seeder
{
    /** Permission slug => label. Policies and admin routes reference these slugs. */
    public const PERMISSIONS = [
        'dashboard.view' => 'View dashboard',
        'pages.manage' => 'Manage pages',
        'activities.manage' => 'Manage business activities',
        'projects.manage' => 'Manage projects',
        'articles.manage' => 'Manage articles and categories',
        'articles.publish' => 'Publish articles',
        'media.manage' => 'Manage media library',
        'enquiries.view' => 'View enquiries',
        'enquiries.manage' => 'Update enquiries and add notes',
        'enquiries.export' => 'Export enquiries',
        'careers.manage' => 'Manage vacancies',
        'applications.view' => 'View job applications and CVs',
        'applications.manage' => 'Update job applications',
        'users.manage' => 'Manage administrators',
        'audit.view' => 'View audit log',
        'settings.manage' => 'Manage site settings',
    ];

    /** Least-privilege role definitions. The super administrator implicitly holds every permission. */
    public const ROLES = [
        'super-admin' => ['Super administrator', 'Full access, including administrator accounts.', []],
        'content-editor' => ['Content editor', 'Pages, activities, projects, articles and media.', ['dashboard.view', 'pages.manage', 'activities.manage', 'projects.manage', 'articles.manage', 'articles.publish', 'media.manage']],
        'office' => ['Management office', 'Handles business enquiries.', ['dashboard.view', 'enquiries.view', 'enquiries.manage', 'enquiries.export']],
        'recruiter' => ['Recruiter', 'Vacancies and job applications.', ['dashboard.view', 'careers.manage', 'applications.view', 'applications.manage']],
        'auditor' => ['Auditor', 'Read-only oversight.', ['dashboard.view', 'enquiries.view', 'audit.view']],
    ];

    public function run(): void
    {
        foreach (self::PERMISSIONS as $slug => $name) {
            Permission::updateOrCreate(['slug' => $slug], ['name' => $name]);
        }

        foreach (self::ROLES as $slug => [$name, $description, $permissions]) {
            $role = Role::updateOrCreate(['slug' => $slug], ['name' => $name, 'description' => $description]);
            $role->permissions()->sync(Permission::whereIn('slug', $permissions)->pluck('id'));
        }
    }
}
