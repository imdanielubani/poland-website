<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\Seo;
use Illuminate\Contracts\View\View;

final class LegalController extends Controller
{
    /** @var array<string, array{0: string, 1: string}> slug => [title, description] */
    private const PAGES = [
        'privacy-policy' => ['Privacy Policy', 'How RAVHOLD Sp. z o.o. processes personal data submitted through this website.'],
        'cookie-policy' => ['Cookie Policy', 'Which cookies this website uses, why, and how to manage your preferences.'],
        'terms-of-use' => ['Terms of Use', 'Terms governing the use of the RAVHOLD corporate website.'],
        'gdpr' => ['GDPR Information', 'Information on your rights under the General Data Protection Regulation (EU) 2016/679.'],
        'accessibility' => ['Accessibility Statement', 'Accessibility commitments and known limitations of the RAVHOLD website.'],
    ];

    public function show(string $slug): View
    {
        [$title, $description] = self::PAGES[$slug] ?? abort(404);

        return view('pages.legal.'.$slug, [
            'title' => $title,
            'seo' => Seo::make($title, $description),
        ]);
    }

    /**
     * @return list<string>
     */
    public static function slugs(): array
    {
        return array_keys(self::PAGES);
    }
}
