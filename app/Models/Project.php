<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\HasSeo;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use Auditable, HasFactory, HasSeo, Publishable {
        Publishable::scopePublished as protected basePublished;
    }

    protected $fillable = ['slug', 'title', 'summary', 'body', 'project_category_id', 'business_activity_id', 'cover_media_id', 'period', 'status', 'is_verified', 'published_at', 'sort_order'];

    protected function casts(): array
    {
        return ['is_verified' => 'boolean', 'published_at' => 'datetime'];
    }

    /** Only verified projects may ever appear publicly. */
    public function scopePublished(Builder $query): Builder
    {
        return $this->basePublished($query)->where('is_verified', true);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProjectCategory::class, 'project_category_id');
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(BusinessActivity::class, 'business_activity_id');
    }

    public function cover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_media_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order');
    }
}
