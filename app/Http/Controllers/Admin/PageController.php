<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesSeo;
use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Fixed-layout corporate pages (home, about, investments). Their copy is
 * structured JSON; the page set itself is defined by the site's templates.
 */
final class PageController extends Controller
{
    use ManagesSeo;

    public function index(): View
    {
        return view('admin.pages.index', ['pages' => Page::with('editor')->orderBy('id')->get()]);
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.edit', [
            'page' => $page->load('seo'),
            'json' => json_encode($page->content, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'content' => ['required', 'string', 'max:200000'],
            'status' => ['required', 'in:draft,published'],
        ] + $this->seoRules());

        $content = $this->decodeJsonField($request, 'content');
        $missing = array_diff(array_keys($page->content ?? []), array_keys($content));
        if ($missing !== []) {
            return back()->withInput()->withErrors(['content' => 'These sections are required by the page layout and cannot be removed: '.implode(', ', $missing).'.']);
        }
        if ($page->slug === 'home' && $request->input('status') !== 'published') {
            return back()->withInput()->withErrors(['status' => 'The home page must remain published.']);
        }

        $page->fill(['title' => $request->input('title'), 'content' => $content, 'status' => $request->input('status')]);
        $page->published_at ??= now();
        $page->forceFill(['updated_by' => $request->user()->getKey()])->save();
        $this->saveSeo($page, $request);

        return redirect()->route('admin.pages.index')->with('status', "“{$page->title}” saved.");
    }
}
