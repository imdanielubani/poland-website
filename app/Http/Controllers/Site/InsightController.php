<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Support\Markdown;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class InsightController extends Controller
{
    private const PER_PAGE = 9;

    private const RELATED = 3;

    public function index(Request $request, ?ArticleCategory $category = null): View
    {
        $search = Str::limit(trim($request->string('q')->toString()), 100, '');
        $type = array_key_exists($request->string('type')->toString(), Article::TYPES) ? $request->string('type')->toString() : null;

        $query = Article::query()->published()->with('category')
            ->when($category, fn (Builder $q) => $q->where('article_category_id', $category->id))
            ->when($type, fn (Builder $q) => $q->where('type', $type))
            ->when($search !== '', function (Builder $q) use ($search): void {
                $like = '%'.addcslashes($search, '%_\\').'%';
                $q->where(fn (Builder $w) => $w->where('title', 'like', $like)->orWhere('excerpt', 'like', $like)->orWhere('body', 'like', $like));
            })
            ->orderByDesc('published_at');

        $filtering = $category || $type || $search !== '';
        $featured = $filtering || $request->integer('page', 1) > 1 ? null : Article::query()->published()->with('category')->where('is_featured', true)->latest('published_at')->first();

        $articles = $query->when($featured, fn (Builder $q) => $q->whereKeyNot($featured->getKey()))
            ->paginate(self::PER_PAGE)->withQueryString();

        $title = $category ? $category->name.' — Insights' : 'Insights';
        $seo = Seo::make($title, $category?->description
            ? $category->description.' Commentary and announcements from RAVHOLD.'
            : 'News, company announcements and editorial commentary on fuels, trade, property, governance and professional practice from RAVHOLD Sp. z o.o.');
        if ($search !== '' || $articles->currentPage() > 1) {
            $seo = $seo->noindex();
        }

        return view('pages.insights.index', [
            'articles' => $articles,
            'featured' => $featured,
            'categories' => ArticleCategory::query()->whereHas('articles', fn (Builder $q) => $q->published())->orderBy('name')->get(),
            'category' => $category,
            'search' => $search,
            'type' => $type,
            'seo' => $seo,
        ]);
    }

    public function show(string $slug): View
    {
        $article = Article::query()->published()->with(['category', 'seo'])->where('slug', $slug)->firstOrFail();

        $related = Article::query()->published()->with('category')->whereKeyNot($article->getKey())
            ->orderByRaw('CASE WHEN article_category_id = ? THEN 0 ELSE 1 END', [$article->article_category_id])
            ->orderByDesc('published_at')->limit(self::RELATED)->get();

        $url = route('insights.show', $article->slug);
        $seo = Seo::make($article->seoTitle($article->title), $article->seoDescription($article->excerpt), $article->image)
            ->withType('article')
            ->withJsonLd([[
                '@context' => 'https://schema.org',
                '@type' => 'Article',
                'headline' => $article->title,
                'description' => $article->excerpt,
                'datePublished' => $article->published_at->toIso8601String(),
                'dateModified' => $article->updated_at->toIso8601String(),
                'articleSection' => $article->category_name,
                'mainEntityOfPage' => $url,
                'author' => ['@type' => 'Organization', 'name' => config('company.name')],
                'publisher' => ['@type' => 'Organization', 'name' => config('company.legal_name'), 'logo' => ['@type' => 'ImageObject', 'url' => asset('branding/logo/png/ravhold-monogram-512.png')]],
            ]]);

        return view('pages.insights.show', [
            'article' => $article,
            'html' => Markdown::toHtml($article->body),
            'related' => $related,
            'shareUrl' => $url,
            'seo' => $seo,
        ]);
    }
}
