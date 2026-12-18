<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesSeo;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Support\ImageRegister;
use App\Support\Markdown;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

final class ArticleController extends Controller
{
    use ManagesSeo;

    public function index(Request $request): View
    {
        $search = Str::limit(trim($request->string('q')->toString()), 100, '');
        $status = in_array($request->string('status')->toString(), ['draft', 'published'], true) ? $request->string('status')->toString() : null;

        return view('admin.articles.index', [
            'articles' => Article::with('category')
                ->when($status, fn (Builder $q) => $q->where('status', $status))
                ->when($search !== '', fn (Builder $q) => $q->where('title', 'like', '%'.addcslashes($search, '%_\\').'%'))
                ->latest('updated_at')->paginate(25)->withQueryString(),
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return $this->form(new Article(['type' => 'commentary', 'status' => 'draft']));
    }

    public function store(Request $request): RedirectResponse
    {
        $article = new Article;
        $this->persist($request, $article);

        return redirect()->route('admin.articles.edit', $article)->with('status', 'Article created.');
    }

    public function edit(Article $article): View
    {
        return $this->form($article->load('seo'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $this->persist($request, $article);

        return redirect()->route('admin.articles.edit', $article)->with('status', 'Article saved.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->seo()?->delete();
        $article->delete();

        return redirect()->route('admin.articles.index')->with('status', 'Article deleted.');
    }

    /** Server-side Markdown preview using the same safe renderer as the public site. */
    public function preview(Request $request): JsonResponse
    {
        $request->validate(['body' => ['nullable', 'string', 'max:100000']]);

        return response()->json(['html' => Markdown::toHtml((string) $request->input('body'))]);
    }

    private function form(Article $article): View
    {
        return view('admin.articles.form', [
            'article' => $article,
            'categories' => ArticleCategory::orderBy('name')->pluck('name', 'id'),
            'images' => ImageRegister::slugs(),
            'canPublish' => request()->user()->hasPermission('articles.publish'),
        ]);
    }

    private function persist(Request $request, Article $article): void
    {
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('title')))]);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'string', 'max:160', 'regex:/^[a-z0-9-]+$/', Rule::unique('articles', 'slug')->ignore($article)],
            'excerpt' => ['required', 'string', 'max:300'],
            'body' => ['required', 'string', 'max:100000'],
            'type' => ['required', Rule::in(array_keys(Article::TYPES))],
            'article_category_id' => ['nullable', 'integer', Rule::exists('article_categories', 'id')],
            'image' => ['nullable', Rule::in(ImageRegister::slugs())],
            'is_featured' => ['nullable', 'boolean'],
            'status' => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
        ] + $this->seoRules());

        $publishing = $data['status'] === 'published';
        abort_if($publishing && ! $request->user()->hasPermission('articles.publish'), 403, 'You may save drafts but not publish.');

        $article->fill([
            'title' => $data['title'], 'slug' => $data['slug'], 'excerpt' => $data['excerpt'], 'body' => $data['body'],
            'type' => $data['type'], 'article_category_id' => $data['article_category_id'] ?? null, 'image' => $data['image'] ?? null,
            'is_featured' => $request->boolean('is_featured'), 'status' => $data['status'],
            'published_at' => $publishing ? (isset($data['published_at']) ? Carbon::parse($data['published_at']) : ($article->published_at ?? now())) : ($data['published_at'] ?? null),
        ]);
        $article->author_id ??= $request->user()->getKey();
        $article->save();

        if ($article->is_featured) {
            Article::whereKeyNot($article->getKey())->where('is_featured', true)->update(['is_featured' => false]);
        }
        $this->saveSeo($article, $request);
    }
}
