<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Content\ActivityCatalog;
use App\Http\Controllers\Controller;
use App\Support\Seo;
use Illuminate\Contracts\View\View;

final class ActivityController extends Controller
{
    public function __construct(private readonly ActivityCatalog $catalog) {}

    public function index(): View
    {
        return view('pages.activities.index', [
            'activities' => $this->catalog->all(),
            'seo' => Seo::make(
                'Business Activities',
                'The registered business areas of RAVHOLD Sp. z o.o.: energy and fuel wholesale, real estate, financial activities, consulting, corporate management, recruitment, communications and professional services.',
            ),
        ]);
    }

    public function show(string $slug): View
    {
        $activity = $this->catalog->find($slug) ?? abort(404);

        return view('pages.activities.show', [
            'activity' => $activity,
            'related' => $this->catalog->all()->where('slug', '!=', $slug)->take(3)->values(),
            'seo' => Seo::make($activity['name'], $activity['short']),
        ]);
    }
}
