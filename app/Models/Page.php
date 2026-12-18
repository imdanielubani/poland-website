<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\HasSeo;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Page extends Model
{
    use Auditable, HasFactory, HasSeo, Publishable;

    protected $fillable = ['slug', 'title', 'template', 'content', 'body', 'hero_image', 'status', 'published_at'];

    protected function casts(): array
    {
        return ['content' => 'array', 'published_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::saved(fn (Page $page) => \App\Content\PageContent::flush($page->slug));
        static::deleted(fn (Page $page) => \App\Content\PageContent::flush($page->slug));
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
