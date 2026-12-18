<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\Seo;
use Illuminate\Contracts\View\View;

final class HomeController extends Controller
{
    public function __invoke(): View
    {
        $seo = Seo::make(
            'RAVHOLD — Diversified Polish holding company',
            'RAVHOLD Sp. z o.o. is a Polish limited liability company registered since 2009, active across fuel wholesale, property, financial and professional business areas.',
        );

        return view('pages.home', ['seo' => $seo]);
    }
}
