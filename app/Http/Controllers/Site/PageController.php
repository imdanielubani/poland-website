<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Content\PageContent;
use App\Http\Controllers\Controller;
use App\Support\Seo;
use App\Support\StructuredData;
use Illuminate\Contracts\View\View;

/**
 * Corporate pages with a fixed structure (About, Investments & Development).
 */
final class PageController extends Controller
{
    public function __construct(private readonly PageContent $pages) {}

    public function about(): View
    {
        return $this->render('about', 'pages.about');
    }

    public function investments(): View
    {
        return $this->render('investments', 'pages.investments');
    }

    private function render(string $slug, string $view): View
    {
        $c = $this->pages->get($slug);
        $seo = Seo::make($c['seo']['title'], $c['seo']['description'], isset($c['hero']['image']) ? "images/{$c['hero']['image']}-1920.jpg" : null);

        if (! empty($c['faq'])) {
            $seo = $seo->withJsonLd(StructuredData::faq($c['faq']));
        }

        return view($view, ['c' => $c, 'seo' => $seo]);
    }
}
