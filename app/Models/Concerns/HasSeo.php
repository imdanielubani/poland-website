<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\SeoMetadata;
use Illuminate\Database\Eloquent\Relations\MorphOne;

/**
 * Gives a model optional per-record SEO overrides.
 */
trait HasSeo
{
    public function seo(): MorphOne
    {
        return $this->morphOne(SeoMetadata::class, 'seoable');
    }

    public function seoTitle(string $fallback): string
    {
        return $this->seo?->title ?: $fallback;
    }

    public function seoDescription(string $fallback): string
    {
        return $this->seo?->description ?: $fallback;
    }
}
