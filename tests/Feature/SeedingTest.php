<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Content\ActivityCatalog;
use App\Models\BusinessActivity;
use App\Models\Page;
use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use Tests\TestCase;

final class SeedingTest extends TestCase
{
    public function test_seeders_create_baseline_content_without_demo_data(): void
    {
        $this->assertSame(9, BusinessActivity::count());
        $this->assertSame(['about', 'careers', 'home', 'investments'], Page::orderBy('slug')->pluck('slug')->all());
        $this->assertSame(5, Role::count());
        $this->assertSame(0, Project::count(), 'Projects must never be seeded');
        $this->assertSame(0, User::count(), 'No administrator is created without explicit credentials');
    }

    public function test_cms_edits_to_activities_appear_on_the_site(): void
    {
        BusinessActivity::where('slug', 'wholesale-trade')->update(['name' => 'Placeholder']); // query update bypasses events
        ActivityCatalog::flush();
        $activity = BusinessActivity::where('slug', 'wholesale-trade')->first();
        $activity->name = 'Wholesale Fuel Trade';
        $activity->save();

        $this->get('/business-activities')->assertSee('Wholesale Fuel Trade');
    }

    public function test_unpublished_activity_returns_404(): void
    {
        BusinessActivity::where('slug', 'wholesale-trade')->first()->update(['is_published' => false]);

        $this->get('/business-activities/wholesale-trade')->assertNotFound();
    }

    public function test_page_copy_edited_in_the_cms_is_rendered(): void
    {
        $page = Page::where('slug', 'home')->first();
        $content = $page->content;
        $content['hero']['title'] = 'Edited headline for the home page.';
        $page->update(['content' => $content]);

        $this->get('/')->assertSee('Edited headline for the home page.');
    }
}
