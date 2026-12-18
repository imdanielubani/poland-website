<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\HasSeo;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    use Auditable, HasFactory, HasSeo, Publishable;

    public const TYPES = ['commentary' => 'Industry commentary', 'announcement' => 'Company announcement'];

    private const WORDS_PER_MINUTE = 220;

    protected $fillable = ['slug', 'title', 'excerpt', 'body', 'type', 'article_category_id', 'image', 'cover_media_id', 'is_featured', 'status', 'published_at'];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean', 'published_at' => 'datetime', 'reading_minutes' => 'integer'];
    }

    protected static function booted(): void
    {
        static::saving(function (Article $article): void {
            $words = str_word_count(strip_tags((string) $article->body));
            $article->reading_minutes = max(1, (int) ceil($words / self::WORDS_PER_MINUTE));
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ArticleCategory::class, 'article_category_id');
    }

    public function cover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_media_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? self::TYPES['commentary'];
    }

    /** Values used by the shared article card component. */
    public function getCategoryNameAttribute(): string
    {
        return $this->category?->name ?? $this->typeLabel();
    }
}
