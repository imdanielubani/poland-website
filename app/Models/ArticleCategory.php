<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArticleCategory extends Model
{
    use Auditable;

    protected $fillable = ['slug', 'name', 'description'];

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }
}
