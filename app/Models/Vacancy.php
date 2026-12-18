<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vacancy extends Model
{
    use HasFactory, Publishable {
        Publishable::scopePublished as protected basePublished;
    }

    public const CATEGORIES = [
        'energy-trading' => 'Energy & trading',
        'finance-accounting' => 'Finance & accounting',
        'property' => 'Property',
        'consulting-management' => 'Consulting & management',
        'communications' => 'Communications',
        'administration' => 'Administration',
    ];

    protected $fillable = ['slug', 'title', 'category', 'employment_type', 'work_mode', 'summary', 'body', 'status', 'published_at', 'closes_on'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime', 'closes_on' => 'date'];
    }

    /** Published and not past its closing date. */
    public function scopePublished(Builder $query): Builder
    {
        return $this->basePublished($query)->where(fn (Builder $q) => $q->whereNull('closes_on')->orWhereDate('closes_on', '>=', today()));
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }
}
