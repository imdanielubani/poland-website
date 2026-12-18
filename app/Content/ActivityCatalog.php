<?php

declare(strict_types=1);

namespace App\Content;

use Illuminate\Support\Collection;

/**
 * Read access to the business-activity areas.
 * Backed by the canonical content file until the CMS tables exist.
 */
final class ActivityCatalog
{
    /** @var Collection<int, array<string, mixed>>|null */
    private ?Collection $items = null;

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function all(): Collection
    {
        return $this->items ??= collect(require database_path('content/activities.php'));
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(string $slug): ?array
    {
        return $this->all()->firstWhere('slug', $slug);
    }
}
