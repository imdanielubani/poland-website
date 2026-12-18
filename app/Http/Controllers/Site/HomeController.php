<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Content\ActivityCatalog;
use App\Content\PageContent;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Support\Seo;
use Illuminate\Contracts\View\View;

final class HomeController extends Controller
{
    public function __invoke(PageContent $pages, ActivityCatalog $activities): View
    {
        $c = $pages->get('home');

        return view('pages.home', [
            'c' => $c,
            'activities' => $activities->all(),
            'articles' => Article::query()->published()->with('category')->latest('published_at')->limit(3)->get(),
            'seo' => Seo::make($c['seo']['title'], $c['seo']['description'], 'images/hero-architecture-1920.jpg'),
        ]);
    }
}
