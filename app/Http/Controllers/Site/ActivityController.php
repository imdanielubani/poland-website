<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Content\ActivityCatalog;
use App\Http\Controllers\Controller;
use App\Support\Seo;
use App\Support\StructuredData;
use Illuminate\Contracts\View\View;

final class ActivityController extends Controller
{
    /** Thematic neighbours shown as "related" on each activity page. */
    private const RELATED = [
        'energy-and-commodities' => ['wholesale-trade', 'corporate-management', 'financial-activities'],
        'wholesale-trade' => ['energy-and-commodities', 'business-consulting', 'professional-and-technical-services'],
        'real-estate-and-property' => ['financial-activities', 'corporate-management', 'business-consulting'],
        'financial-activities' => ['corporate-management', 'professional-and-technical-services', 'real-estate-and-property'],
        'business-consulting' => ['corporate-management', 'public-relations-and-communications', 'recruitment-and-employment'],
        'corporate-management' => ['business-consulting', 'financial-activities', 'energy-and-commodities'],
        'recruitment-and-employment' => ['business-consulting', 'professional-and-technical-services', 'public-relations-and-communications'],
        'public-relations-and-communications' => ['business-consulting', 'recruitment-and-employment', 'corporate-management'],
        'professional-and-technical-services' => ['financial-activities', 'business-consulting', 'corporate-management'],
    ];

    public function __construct(private readonly ActivityCatalog $catalog) {}

    public function index(): View
    {
        return view('pages.activities.index', [
            'activities' => $this->catalog->all(),
            'seo' => Seo::make(
                'Business Activities',
                'The registered business areas of RAVHOLD Sp. z o.o.: energy and fuel wholesale, real estate, financial activities, consulting, corporate management, recruitment, communications and professional services.',
                'images/corporate-strategy-1920.jpg',
            ),
        ]);
    }

    public function show(string $slug): View
    {
        $activity = $this->catalog->find($slug) ?? abort(404);

        $related = collect(self::RELATED[$slug] ?? [])
            ->map(fn (string $s): ?array => $this->catalog->find($s))
            ->filter()
            ->values();

        $seo = Seo::make(
            $activity['seo_title'] ?? $activity['name'],
            $activity['seo_description'] ?? $activity['short'],
            "images/{$activity['image']}-1920.jpg",
        );

        if (! empty($activity['faq'])) {
            $seo = $seo->withJsonLd(StructuredData::faq($activity['faq']));
        }

        return view('pages.activities.show', compact('activity', 'related', 'seo'));
    }
}
