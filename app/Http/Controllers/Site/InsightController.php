<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\Seo;
use Illuminate\Contracts\View\View;

final class InsightController extends Controller
{
    public function index(): View
    {
        return view('pages.insights.index', [
            'items' => collect(),
            'seo' => Seo::make('Insights', 'News, company announcements and editorial commentary on the sectors in which RAVHOLD is active.'),
        ]);
    }
}
