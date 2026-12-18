<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enquiry extends Model
{
    use HasFactory;

    public const STATUSES = ['new' => 'New', 'in_progress' => 'In progress', 'closed' => 'Closed', 'spam' => 'Spam'];

    /** Only fields a visitor legitimately supplies; status, reference and metadata are set server-side. */
    protected $fillable = ['full_name', 'company', 'email', 'subject', 'business_area', 'message'];

    protected function casts(): array
    {
        return ['consent_at' => 'datetime', 'closed_at' => 'datetime'];
    }

    public function notes(): HasMany
    {
        return $this->hasMany(EnquiryNote::class)->latest();
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
