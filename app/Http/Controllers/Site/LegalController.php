<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Legal documents, authored in Markdown (database/content/legal) and rendered
 * with raw HTML disabled so that content cannot inject markup or scripts.
 */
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

        return view('pages.legal.show', [
            'title' => $title,
            'current' => $slug,
            'html' => self::render($slug),
            'documents' => array_map(fn (array $p): string => $p[0], self::PAGES),
            'seo' => Seo::make($title, $description),
        ]);
    }

    public static function render(string $slug): string
    {
        $path = database_path("content/legal/{$slug}.md");

        return Cache::remember("legal:{$slug}:".filemtime($path), now()->addDay(), fn (): string => Str::markdown(
            (string) file_get_contents($path),
            ['html_input' => 'strip', 'allow_unsafe_links' => false],
        ));
    }

    /**
     * @return list<string>
     */
    public static function slugs(): array
    {
        return array_keys(self::PAGES);
    }
}
