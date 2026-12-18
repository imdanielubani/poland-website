<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

/**
 * Records create/update/delete of a model made by a signed-in administrator.
 * Only the names of changed attributes are stored, never their values.
 */
trait Auditable
{
    protected static function bootAuditable(): void
    {
        $prefix = fn (Model $m) => str(class_basename($m))->snake()->plural()->toString();

        static::created(fn (Model $m) => auth()->check() && AuditLog::record($prefix($m).'.created', $m));
        static::updated(function (Model $m) use ($prefix): void {
            $fields = array_values(array_diff(array_keys($m->getChanges()), ['updated_at']));
            if (auth()->check() && $fields !== []) {
                AuditLog::record($prefix($m).'.updated', $m, null, ['fields' => $fields]);
            }
        });
        static::deleted(fn (Model $m) => auth()->check() && AuditLog::record($prefix($m).'.deleted', $m, (string) ($m->title ?? $m->name ?? $m->getKey())));
    }
}
