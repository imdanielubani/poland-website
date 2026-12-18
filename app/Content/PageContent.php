<?php

declare(strict_types=1);

namespace App\Content;

use App\Models\Page;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;

/**
 * Structured copy for fixed-layout corporate pages (home, about, investments),
 * stored as JSON on the pages table and editable in the CMS.
 */
final class PageContent
{
    /** @var array<string, array<string, mixed>> */
    private array $cache = [];

    /**
     * @return array<string, mixed>
     */
    public function get(string $slug): array
    {
        return $this->cache[$slug] ??= Cache::rememberForever(self::key($slug), function () use ($slug): array {
            $page = Page::query()->published()->where('slug', $slug)->first();
            abort_if($page === null, 404);

            return $page->content ?? [];
        });
    }

    public function value(string $slug, string $key, mixed $default = null): mixed
    {
        return Arr::get($this->get($slug), $key, $default);
    }

    public static function key(string $slug): string
    {
        return "content.page.{$slug}";
    }

    public static function flush(string $slug): void
    {
        Cache::forget(self::key($slug));
        app()->forgetInstance(self::class);
    }
}
