<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\HasSeo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusinessActivity extends Model
{
    use Auditable, HasFactory, HasSeo;

    protected $fillable = ['slug', 'name', 'short', 'pkd_codes', 'status', 'image', 'content', 'sort_order', 'is_published'];

    protected function casts(): array
    {
        return ['pkd_codes' => 'array', 'content' => 'array', 'is_published' => 'boolean', 'sort_order' => 'integer'];
    }

    protected static function booted(): void
    {
        static::saved(fn () => \App\Content\ActivityCatalog::flush());
        static::deleted(fn () => \App\Content\ActivityCatalog::flush());
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    /**
     * Flattened representation used by views (same shape as the content source).
     *
     * @return array<string, mixed>
     */
    public function toViewArray(): array
    {
        return array_merge($this->content ?? [], [
            'slug' => $this->slug,
            'name' => $this->name,
            'short' => $this->short,
            'pkd' => $this->pkd_codes,
            'status' => $this->status,
            'image' => $this->image,
            'seo_title' => $this->seoTitle($this->content['seo_title'] ?? $this->name),
            'seo_description' => $this->seoDescription($this->content['seo_description'] ?? $this->short),
        ]);
    }
}
