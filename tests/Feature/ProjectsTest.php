<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Project;
use Tests\TestCase;

final class ProjectsTest extends TestCase
{
    public function test_empty_portfolio_explains_verification_policy(): void
    {
        $this->get('/projects')->assertOk()->assertSee('Projects will be published once verified.');
    }

    public function test_only_verified_published_projects_are_listed_and_viewable(): void
    {
        Project::create(['slug' => 'verified', 'title' => 'Verified project', 'summary' => 's', 'body' => 'Detail', 'status' => 'published', 'is_verified' => true, 'published_at' => now()->subDay()]);
        Project::create(['slug' => 'unverified', 'title' => 'Unverified project', 'summary' => 's', 'status' => 'published', 'is_verified' => false, 'published_at' => now()->subDay()]);

        $this->get('/projects')->assertSee('Verified project')->assertDontSee('Unverified project');
        $this->get('/projects/verified')->assertOk()->assertSee('Detail');
        $this->get('/projects/unverified')->assertNotFound();
    }
}
