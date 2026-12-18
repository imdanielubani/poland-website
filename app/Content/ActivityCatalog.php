<?php

declare(strict_types=1);

namespace App\Content;

use App\Models\BusinessActivity;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Read access to published business-activity areas (CMS-managed).
 * Results are cached and invalidated whenever an activity is saved or deleted.
 */
final class ActivityCatalog
{
    public const CACHE_KEY = 'content.activities';

    /** @var Collection<int, array<string, mixed>>|null */
    private ?Collection $items = null;

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function all(): Collection
    {
        return $this->items ??= collect(Cache::rememberForever(self::CACHE_KEY, fn (): array => BusinessActivity::query()
            ->published()
            ->get()
            ->map(fn (BusinessActivity $a): array => $a->toViewArray())
            ->all()));
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(string $slug): ?array
    {
        return $this->all()->firstWhere('slug', $slug);
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        app()->forgetInstance(self::class);
    }
}
