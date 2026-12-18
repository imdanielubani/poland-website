<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\Seo;
use Illuminate\Contracts\View\View;

/**
 * Corporate pages with fixed structure (About, Investments & Development).
 */
final class PageController extends Controller
{
    public function about(): View
    {
        return view('pages.about', [
            'seo' => Seo::make(
                'About RAVHOLD',
                'Corporate profile of RAVHOLD Sp. z o.o., a Polish limited liability company registered in 2009: philosophy, values, approach and registration details.',
            ),
        ]);
    }

    public function investments(): View
    {
        return view('pages.investments', [
            'seo' => Seo::make(
                'Investments & Business Development',
                'How RAVHOLD approaches investment, business development and long-term value creation — principles, risk awareness and strategic focus.',
            ),
        ]);
    }
}
