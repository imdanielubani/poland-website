<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Models\Enquiry;
use App\Models\JobApplication;
use App\Models\Setting;
use App\Services\JobApplicationService;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

/**
 * Deletes personal data that has passed its retention period (GDPR storage limitation).
 * Periods come from the settings table (seeded by SettingsSeeder) with safe defaults. Scheduled daily.
 */
final class PrunePersonalData extends Command
{
    protected $signature = 'ravhold:prune-personal-data {--dry-run : Report what would be deleted without deleting it}';

    protected $description = 'Delete enquiries, job applications (with CV files) and audit entries older than their retention periods';

    /** Retention defaults in months, used when a setting is missing or invalid. */
    private const DEFAULTS = [
        'enquiries.retention_months' => 24,
        'applications.retention_months' => 6,
        'audit.retention_months' => 24,
    ];

    public function handle(JobApplicationService $applications): int
    {
        $dry = (bool) $this->option('dry-run');

        $enquiries = Enquiry::query()->where('created_at', '<', $this->cutoff('enquiries.retention_months'));
        $apps = JobApplication::query()->where('created_at', '<', $this->cutoff('applications.retention_months'));
        $audit = AuditLog::query()->where('created_at', '<', $this->cutoff('audit.retention_months'));

        $counts = [
            'enquiries' => (clone $enquiries)->count(),
            'applications' => (clone $apps)->count(),
            'audit entries' => (clone $audit)->count(),
        ];

        if (! $dry) {
            $this->deleteInChunks($enquiries, fn (Enquiry $e) => $e->delete()); // notes cascade
            $this->deleteInChunks($apps, fn (JobApplication $a) => $applications->delete($a)); // removes the CV file too
            $audit->delete();

            if (array_sum($counts) > 0) {
                AuditLog::record('retention.pruned', null, 'Personal data past its retention period was deleted', $counts);
            }
        }

        foreach ($counts as $label => $n) {
            $this->line(sprintf('%s %d %s', $dry ? 'Would delete' : 'Deleted', $n, $label));
        }

        return self::SUCCESS;
    }

    private function cutoff(string $key): Carbon
    {
        $months = (int) Setting::get($key, self::DEFAULTS[$key]);

        // Guard against a mistaken 0 or negative value wiping all records.
        return now()->subMonths($months >= 1 ? $months : self::DEFAULTS[$key]);
    }

    private function deleteInChunks(Builder $query, callable $delete): void
    {
        $query->chunkById(100, fn ($models) => $models->each($delete));
    }
}
