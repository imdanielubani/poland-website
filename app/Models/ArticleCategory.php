<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArticleCategory extends Model
{
    protected $fillable = ['slug', 'name', 'description'];

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }
}
