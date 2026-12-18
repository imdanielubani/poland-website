<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleCategory;
use Tests\TestCase;

final class InsightsTest extends TestCase
{
    public function test_listing_shows_featured_and_published_articles(): void
    {
        $this->get('/insights')
            ->assertOk()
            ->assertSee('Featured')
            ->assertSee('Trading Liquid Fuels in Poland', false)
            ->assertSee('Industry commentary');
    }

    public function test_seeded_articles_are_labelled_commentary_not_announcements(): void
    {
        $this->assertSame(5, Article::published()->count());
        $this->assertSame(0, Article::where('type', 'announcement')->count());
    }

    public function test_article_page_renders_body_reading_time_sharing_and_related(): void
    {
        $this->get('/insights/ksef-national-e-invoicing')
            ->assertOk()
            ->assertSee('min read')
            ->assertSee('linkedin.com/sharing', false)
            ->assertSee('Related insights')
            ->assertSee('It is not a company announcement', false)
            ->assertSee('"@type":"Article"', false);
    }

    public function test_drafts_and_scheduled_articles_are_not_public(): void
    {
        Article::where('slug', 'ksef-national-e-invoicing')->first()->update(['status' => 'draft']);
        Article::where('slug', 'recruitment-agencies-kraz')->first()->update(['published_at' => now()->addWeek()]);

        $this->get('/insights/ksef-national-e-invoicing')->assertNotFound();
        $this->get('/insights/recruitment-agencies-kraz')->assertNotFound();
        $this->get('/insights')->assertDontSee('KSeF in Practice', false);
    }

    public function test_category_filter(): void
    {
        $category = ArticleCategory::where('slug', 'wholesale-trade')->firstOrFail();

        $this->get(route('insights.category', $category))
            ->assertOk()
            ->assertSee('Counterparty Due Diligence', false)
            ->assertDontSee('KSeF in Practice', false);
    }

    public function test_search_matches_body_text_and_is_not_indexed(): void
    {
        $this->get('/insights?q=KRAZ')
            ->assertOk()
            ->assertSee('Working with Employment Agencies', false)
            ->assertDontSee('Governance in Diversified', false)
            ->assertSee('noindex', false);
    }

    public function test_search_treats_wildcards_literally_and_escapes_output(): void
    {
        $this->get('/insights?q=%25%25%25')->assertOk()->assertSee('0 results', false);
        $this->get('/insights?q=<script>x</script>')->assertOk()->assertDontSee('<script>x</script>', false);
    }

    public function test_pagination(): void
    {
        $category = ArticleCategory::first();
        foreach (range(1, 12) as $i) {
            Article::create(['slug' => "extra-{$i}", 'title' => "Extra {$i}", 'excerpt' => 'e', 'body' => 'body', 'status' => 'published', 'published_at' => now()->subDays(200 + $i), 'article_category_id' => $category->id]);
        }

        $this->get('/insights')->assertSee('rel="next"', false);
        $this->get('/insights?page=2')->assertOk()->assertSee('Extra 12');
    }

    public function test_markdown_strips_raw_html_and_unsafe_links(): void
    {
        Article::create(['slug' => 'unsafe', 'title' => 'Unsafe', 'excerpt' => 'e', 'status' => 'published', 'published_at' => now()->subMinute(),
            'body' => "Text <script>alert(1)</script>\n\n[click](javascript:alert(1)) and [ext](https://example.org)"]);

        $this->get('/insights/unsafe')
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('href="javascript:', false)
            ->assertSee('href="https://example.org" rel="noopener noreferrer"', false);
    }

    public function test_home_page_lists_latest_articles(): void
    {
        $this->get('/')->assertSee('KSeF in Practice', false);
    }
}
