<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\Seo;
use Illuminate\Contracts\View\View;

final class CareersController extends Controller
{
    public function index(): View
    {
        return view('pages.careers.index', [
            'items' => collect(),
            'seo' => Seo::make('Careers', 'Working at RAVHOLD: our approach to people, professional opportunities and current vacancies.'),
        ]);
    }
}
