<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobApplication extends Model
{
    use HasFactory;

    public const STATUSES = ['received' => 'Received', 'reviewing' => 'Under review', 'shortlisted' => 'Shortlisted', 'declined' => 'Declined', 'withdrawn' => 'Withdrawn'];

    /** File columns, reference and status are written by the application service only. */
    protected $fillable = ['category', 'full_name', 'email', 'phone', 'message', 'future_recruitment_consent'];

    protected $hidden = ['cv_path'];

    protected function casts(): array
    {
        return ['consent_at' => 'datetime', 'future_recruitment_consent' => 'boolean', 'cv_size' => 'integer'];
    }

    public function vacancy(): BelongsTo
    {
        return $this->belongsTo(Vacancy::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
