<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Project;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class ContentModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_unverified_projects_are_never_published(): void
    {
        Project::create(['slug' => 'a', 'title' => 'A', 'summary' => 's', 'status' => 'published', 'is_verified' => false, 'published_at' => now()->subDay()]);
        Project::create(['slug' => 'b', 'title' => 'B', 'summary' => 's', 'status' => 'published', 'is_verified' => true, 'published_at' => now()->subDay()]);

        $this->assertSame(['b'], Project::published()->pluck('slug')->all());
    }

    public function test_scheduled_articles_stay_hidden_until_their_publication_time(): void
    {
        Article::create(['slug' => 'live', 'title' => 'Live', 'excerpt' => 'e', 'body' => 'x', 'status' => 'published', 'published_at' => now()->subHour()]);
        Article::create(['slug' => 'later', 'title' => 'Later', 'excerpt' => 'e', 'body' => 'x', 'status' => 'published', 'published_at' => now()->addDay()]);
        Article::create(['slug' => 'draft', 'title' => 'Draft', 'excerpt' => 'e', 'body' => 'x', 'status' => 'draft', 'published_at' => now()->subDay()]);

        $this->assertSame(['live'], Article::published()->pluck('slug')->all());
    }

    public function test_reading_time_is_derived_from_body_length(): void
    {
        $article = Article::create(['slug' => 'long', 'title' => 'T', 'excerpt' => 'e', 'body' => str_repeat('word ', 900)]);

        $this->assertSame(5, $article->reading_minutes);
    }

    public function test_settings_are_cached_and_invalidated_on_save(): void
    {
        Setting::put('site.tagline', 'First');
        $this->assertSame('First', Setting::get('site.tagline'));

        Setting::put('site.tagline', 'Second');
        $this->assertSame('Second', Setting::get('site.tagline'));
    }

    public function test_sensitive_media_columns_are_not_mass_assignable(): void
    {
        $this->assertNotContains('path', (new \App\Models\Media)->getFillable());
        $this->assertNotContains('disk', (new \App\Models\Media)->getFillable());
    }
}
