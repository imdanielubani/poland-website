<?php

declare(strict_types=1);

namespace App\Content;

use Illuminate\Support\Arr;

/**
 * Structured copy for fixed-layout corporate pages (home, about, investments…).
 * Each page's content is a nested array keyed by section.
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
        if (! preg_match('/^[a-z0-9-]+$/', $slug)) {
            throw new \InvalidArgumentException("Invalid page slug [{$slug}].");
        }

        return $this->cache[$slug] ??= require database_path("content/pages/{$slug}.php");
    }

    public function value(string $slug, string $key, mixed $default = null): mixed
    {
        return Arr::get($this->get($slug), $key, $default);
    }
}
