<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\AuditLog;
use App\Models\BusinessActivity;
use App\Models\Page;
use App\Models\Project;
use App\Models\Role;
use Tests\Concerns\CreatesAdministrators;
use Tests\TestCase;

final class AdminContentTest extends TestCase
{
    use CreatesAdministrators;

    /** @return array<string, mixed> */
    private function articlePayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Board reporting in practice', 'slug' => '', 'excerpt' => 'A short summary.',
            'body' => "## Heading\n\nBody text.", 'type' => 'commentary', 'status' => 'draft',
            'article_category_id' => ArticleCategory::first()->id, 'image' => 'news-default',
        ], $overrides);
    }

    public function test_editor_can_create_publish_and_delete_articles_with_audit_trail(): void
    {
        $editor = $this->admin('content-editor');
        $this->actingAs($editor)->post('/admin/articles', $this->articlePayload(['status' => 'published', 'seo_description' => 'Custom description.']))
            ->assertRedirect();

        $article = Article::where('slug', 'board-reporting-in-practice')->sole();
        $this->assertTrue($article->isPublished());
        $this->assertSame('Custom description.', $article->seo->description);
        $this->get('/insights/board-reporting-in-practice')->assertOk()->assertSee('Custom description.', false);
        $this->assertTrue(AuditLog::where('action', 'articles.created')->where('user_id', $editor->id)->exists());

        $this->delete("/admin/articles/{$article->id}")->assertRedirect('/admin/articles');
        $this->assertModelMissing($article);
    }

    public function test_role_without_publish_permission_can_only_save_drafts(): void
    {
        $role = Role::create(['slug' => 'writer', 'name' => 'Writer']);
        $role->permissions()->sync(\App\Models\Permission::whereIn('slug', ['dashboard.view', 'articles.manage'])->pluck('id'));
        $writer = $this->admin('writer');

        $this->actingAs($writer)->post('/admin/articles', $this->articlePayload())->assertRedirect();
        $this->actingAs($writer)->post('/admin/articles', $this->articlePayload(['title' => 'Other', 'status' => 'published']))->assertForbidden();
    }

    public function test_only_one_article_is_featured(): void
    {
        $this->actingAs($this->admin())->post('/admin/articles', $this->articlePayload(['is_featured' => '1']));

        $this->assertSame(1, Article::where('is_featured', true)->count());
        $this->assertSame('board-reporting-in-practice', Article::where('is_featured', true)->value('slug'));
    }

    public function test_article_validation_rejects_bad_slug_and_unknown_image(): void
    {
        $this->actingAs($this->admin())->post('/admin/articles', $this->articlePayload(['slug' => 'ksef-national-e-invoicing', 'image' => '../../etc/passwd']))
            ->assertSessionHasErrors(['slug', 'image']);
    }

    public function test_markdown_preview_is_sanitised(): void
    {
        $this->actingAs($this->admin())->postJson('/admin/articles/preview', ['body' => "# T\n\n<script>x()</script>"])
            ->assertOk()->assertJsonMissing(['html' => '<script>x()</script>'])->assertJsonPath('html', fn ($h) => str_contains($h, '<h1>T</h1>') && ! str_contains($h, '<script>'));
    }

    public function test_project_cannot_be_published_without_verification(): void
    {
        $admin = $this->admin();
        $payload = ['title' => 'Depot upgrade', 'summary' => 'Summary', 'status' => 'published', 'is_verified' => '0'];

        $this->actingAs($admin)->post('/admin/projects', $payload)->assertSessionHasErrors('is_verified');
        $this->actingAs($admin)->post('/admin/projects', ['is_verified' => '1'] + $payload)->assertRedirect();
        $this->get('/projects/depot-upgrade')->assertOk();
    }

    public function test_page_copy_edits_validate_json_and_keep_sections(): void
    {
        $admin = $this->admin('content-editor');
        $page = Page::where('slug', 'about')->first();
        $content = $page->content;

        $this->actingAs($admin)->put("/admin/pages/{$page->id}", ['title' => 'About', 'status' => 'published', 'content' => '{not json'])
            ->assertSessionHasErrors('content');

        unset($content['values']);
        $this->put("/admin/pages/{$page->id}", ['title' => 'About', 'status' => 'published', 'content' => json_encode($content)])
            ->assertSessionHasErrors('content');

        $content = $page->content;
        $content['hero']['title'] = 'A refreshed About headline.';
        $this->put("/admin/pages/{$page->id}", ['title' => 'About', 'status' => 'published', 'content' => json_encode($content)])
            ->assertRedirect('/admin/pages');
        $this->get('/about')->assertSee('A refreshed About headline.');
    }

    public function test_home_page_cannot_be_unpublished(): void
    {
        $page = Page::where('slug', 'home')->first();
        $this->actingAs($this->admin())->put("/admin/pages/{$page->id}", ['title' => 'Home', 'status' => 'draft', 'content' => json_encode($page->content)])
            ->assertSessionHasErrors('status');
    }

    public function test_activity_can_be_hidden_and_pkd_codes_are_restricted(): void
    {
        $activity = BusinessActivity::where('slug', 'financial-activities')->first();
        $payload = ['name' => $activity->name, 'short' => $activity->short, 'status' => 'registered', 'image' => $activity->image, 'sort_order' => 4,
            'pkd_codes' => ['99.99.Z'], 'content' => json_encode($activity->content)];

        $this->actingAs($this->admin())->put("/admin/activities/{$activity->id}", $payload)->assertSessionHasErrors('pkd_codes.0');

        $payload['pkd_codes'] = $activity->pkd_codes;
        $payload['is_published'] = '0';
        $this->put("/admin/activities/{$activity->id}", $payload)->assertRedirect('/admin/activities');
        $this->get('/business-activities/financial-activities')->assertNotFound();
    }

    public function test_category_with_articles_cannot_be_deleted(): void
    {
        $category = Article::first()->category;
        $this->actingAs($this->admin())->delete("/admin/categories/{$category->id}")->assertSessionHasErrors('category');
        $this->assertModelExists($category);
    }

    public function test_office_role_cannot_reach_content_management(): void
    {
        $office = $this->admin('office');
        foreach (['/admin/pages', '/admin/activities', '/admin/articles', '/admin/projects', '/admin/categories'] as $url) {
            $this->actingAs($office)->get($url)->assertForbidden();
        }
    }
}
