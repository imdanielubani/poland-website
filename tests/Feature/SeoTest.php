<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Article;
use Tests\TestCase;

final class SeoTest extends TestCase
{
    public function test_sitemap_lists_public_pages_and_excludes_admin_and_drafts(): void
    {
        $draft = Article::query()->published()->firstOrFail();
        $draft->forceFill(['status' => 'draft'])->save();
        $published = Article::query()->published()->firstOrFail();

        $response = $this->get('/sitemap.xml');

        $response->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml, 'Sitemap must be well-formed XML');

        $locs = collect($xml->xpath('//*[local-name()="loc"]'))->map(fn ($loc) => (string) $loc);
        $this->assertGreaterThan(20, $locs->count());
        foreach (['home', 'about', 'investments', 'activities.index', 'insights.index', 'careers.index', 'contact'] as $name) {
            $this->assertContains(route($name), $locs, "Missing {$name}");
        }
        $this->assertContains(route('insights.show', $published->slug), $locs);
        $this->assertTrue($locs->contains(fn ($l) => str_starts_with($l, route('activities.index').'/')), 'Activity pages missing');
        $this->assertNotContains(route('insights.show', $draft->slug), $locs);
        $this->assertTrue($locs->every(fn ($l) => ! str_contains($l, '/admin')));
    }

    public function test_robots_blocks_everything_outside_production(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /', false);
    }

    public function test_robots_in_production_points_to_sitemap_and_never_reveals_the_admin_path(): void
    {
        $this->app->detectEnvironment(fn () => 'production');

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap: '.route('sitemap'), false)
            ->assertDontSee(config('admin.path'), false)
            ->assertDontSee("Disallow: /\n", false);
    }

    public function test_every_page_has_organization_and_website_schema_without_location_data(): void
    {
        $html = $this->get('/about')->assertOk()->getContent();
        $graphs = $this->jsonLd($html);

        $org = collect($graphs)->firstWhere('@type', 'Organization');
        $this->assertNotNull($org);
        $this->assertSame('RAVHOLD Spółka z ograniczoną odpowiedzialnością', $org['legalName']);
        $this->assertSame(['KRS', 'NIP', 'REGON'], array_column($org['identifier'], 'propertyID'));
        $this->assertNotNull(collect($graphs)->firstWhere('@type', 'WebSite'));

        $json = json_encode($graphs);
        foreach (['address', 'location', 'telephone', 'email', 'geo', 'areaServed', 'contactPoint', 'PostalAddress', 'Place'] as $banned) {
            $this->assertStringNotContainsString('"'.$banned, $json, "Structured data must not contain {$banned}");
        }
    }

    public function test_breadcrumb_schema_matches_visible_trail(): void
    {
        $html = $this->get(route('activities.index'))->assertOk()->getContent();
        $lists = collect($this->jsonLd($html))->where('@type', 'BreadcrumbList')->values();

        $this->assertCount(1, $lists);
        $items = $lists[0]['itemListElement'];
        $this->assertSame('Home', $items[0]['name']);
        $this->assertSame(route('home'), $items[0]['item']);
        $this->assertSame(route('activities.index'), end($items)['item']);
    }

    public function test_pages_have_canonical_and_open_graph_tags(): void
    {
        $this->get('/contact')
            ->assertSee('<link rel="canonical" href="'.route('contact').'">', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('rel="sitemap"', false);
    }

    /** @return list<array<string, mixed>> */
    private function jsonLd(string $html): array
    {
        preg_match_all('#<script type="application/ld\+json"[^>]*>(.*?)</script>#s', $html, $m);

        return array_map(fn (string $j) => json_decode($j, true, flags: JSON_THROW_ON_ERROR), $m[1]);
    }
}
