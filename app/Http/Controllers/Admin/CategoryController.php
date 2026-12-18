<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArticleCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

final class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', ['categories' => ArticleCategory::withCount('articles')->orderBy('name')->get(), 'category' => new ArticleCategory]);
    }

    public function store(Request $request): RedirectResponse
    {
        ArticleCategory::create($this->validated($request));

        return back()->with('status', 'Category created.');
    }

    public function edit(ArticleCategory $category): View
    {
        return view('admin.categories.index', ['categories' => ArticleCategory::withCount('articles')->orderBy('name')->get(), 'category' => $category]);
    }

    public function update(Request $request, ArticleCategory $category): RedirectResponse
    {
        $category->update($this->validated($request, $category));

        return redirect()->route('admin.categories.index')->with('status', 'Category saved.');
    }

    public function destroy(ArticleCategory $category): RedirectResponse
    {
        if ($category->articles()->exists()) {
            return back()->withErrors(['category' => 'Move or delete the articles in this category first.']);
        }
        $category->delete();

        return back()->with('status', 'Category deleted.');
    }

    /** @return array<string, mixed> */
    private function validated(Request $request, ?ArticleCategory $category = null): array
    {
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        return $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9-]+$/', Rule::unique('article_categories', 'slug')->ignore($category)],
            'description' => ['nullable', 'string', 'max:300'],
        ]);
    }
}
