<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectCategory extends Model
{
    use Auditable;

    protected $fillable = ['slug', 'name'];

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }
}
