<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\Seo;
use Illuminate\Contracts\View\View;

final class ProjectController extends Controller
{
    public function index(): View
    {
        return view('pages.projects.index', [
            'items' => collect(),
            'seo' => Seo::make('Projects', 'Selected projects and portfolio of RAVHOLD Sp. z o.o. Only verified projects are published.'),
        ]);
    }
}
