<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Content\ActivityCatalog;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Project;
use App\Models\Vacancy;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use XMLWriter;

/**
 * XML sitemap and robots.txt. Only published, indexable public URLs are listed.
 * The administration area is never mentioned (its path is private); its responses
 * carry X-Robots-Tag: noindex instead.
 */
final class SeoController extends Controller
{
    private const CACHE_SECONDS = 3600;

    public function sitemap(ActivityCatalog $catalog): Response
    {
        $xml = Cache::remember('seo.sitemap', self::CACHE_SECONDS, fn (): string => $this->toXml($this->urls($catalog)));

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $lines = app()->isProduction()
            ? ['User-agent: *', 'Disallow: /*?q=', '', 'Sitemap: '.route('sitemap')] // the admin path is private: never listed here
            : ['User-agent: *', 'Disallow: /']; // never index staging or local copies

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    /**
     * @param  list<array{loc: string, lastmod: ?string}>  $urls
     */
    private function toXml(array $urls): string
    {
        $w = new XMLWriter;
        $w->openMemory();
        $w->setIndent(true);
        $w->startDocument('1.0', 'UTF-8');
        $w->startElement('urlset');
        $w->writeAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');

        foreach ($urls as $url) {
            $w->startElement('url');
            $w->writeElement('loc', $url['loc']);
            if ($url['lastmod']) {
                $w->writeElement('lastmod', $url['lastmod']);
            }
            $w->endElement();
        }

        $w->endElement();
        $w->endDocument();

        return $w->outputMemory();
    }

    /**
     * @return list<array{loc: string, lastmod: ?string}>
     */
    private function urls(ActivityCatalog $catalog): array
    {
        $static = ['home', 'about', 'investments', 'activities.index', 'projects.index', 'insights.index', 'careers.index', 'contact'];
        $urls = array_map(fn (string $name): array => ['loc' => route($name), 'lastmod' => null], $static);

        foreach ($catalog->all() as $activity) {
            $urls[] = ['loc' => route('activities.show', $activity['slug']), 'lastmod' => null];
        }

        Article::query()->published()->latest('published_at')->get(['slug', 'updated_at'])
            ->each(function (Article $a) use (&$urls): void {
                $urls[] = ['loc' => route('insights.show', $a->slug), 'lastmod' => $a->updated_at?->toAtomString()];
            });

        ArticleCategory::query()->whereHas('articles', fn ($q) => $q->published())->get(['id', 'slug'])
            ->each(function (ArticleCategory $c) use (&$urls): void {
                $urls[] = ['loc' => route('insights.category', $c->slug), 'lastmod' => null];
            });

        Project::query()->published()->get(['slug', 'updated_at'])
            ->each(function (Project $p) use (&$urls): void {
                $urls[] = ['loc' => route('projects.show', $p->slug), 'lastmod' => $p->updated_at?->toAtomString()];
            });

        Vacancy::query()->published()->get(['slug', 'updated_at'])
            ->each(function (Vacancy $v) use (&$urls): void {
                $urls[] = ['loc' => route('careers.show', $v->slug), 'lastmod' => $v->updated_at?->toAtomString()];
            });

        foreach (LegalController::slugs() as $slug) {
            $urls[] = ['loc' => route('legal.show', $slug), 'lastmod' => null];
        }

        return $urls;
    }
}
