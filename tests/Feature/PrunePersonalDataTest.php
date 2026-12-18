<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Enquiry;
use App\Models\JobApplication;
use App\Models\Setting;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

final class PrunePersonalDataTest extends TestCase
{
    private function enquiry(string $age): Enquiry
    {
        $e = new Enquiry(['full_name' => 'Test Person', 'email' => 'person@example.test', 'subject' => 'Subject', 'message' => 'Message body text']);
        $e->forceFill(['reference' => 'T'.substr(uniqid(), -12), 'consent_at' => now(), 'privacy_version' => 'test', 'created_at' => now()->sub($age)])->save();

        return $e;
    }

    private function application(string $age, string $path): JobApplication
    {
        Storage::disk('local')->put($path, '%PDF-1.4 test');
        $a = new JobApplication(['full_name' => 'Applicant', 'email' => 'applicant@example.test']);
        $a->forceFill(['reference' => 'A'.substr(uniqid(), -12), 'cv_path' => $path, 'cv_original_name' => 'cv.pdf', 'cv_mime' => 'application/pdf', 'cv_size' => 13, 'consent_at' => now(), 'created_at' => now()->sub($age)])->save();

        return $a;
    }

    public function test_deletes_only_records_past_retention_including_cv_files(): void
    {
        Storage::fake('local');
        $oldEnquiry = $this->enquiry('25 months');
        $newEnquiry = $this->enquiry('23 months');
        $oldApp = $this->application('7 months', 'applications/old.pdf');
        $newApp = $this->application('5 months', 'applications/new.pdf');

        $this->artisan('ravhold:prune-personal-data')->assertSuccessful();

        $this->assertModelMissing($oldEnquiry);
        $this->assertModelExists($newEnquiry);
        $this->assertModelMissing($oldApp);
        $this->assertModelExists($newApp);
        Storage::disk('local')->assertMissing('applications/old.pdf');
        Storage::disk('local')->assertExists('applications/new.pdf');
        $this->assertTrue(AuditLog::where('action', 'retention.pruned')->exists());
    }

    public function test_dry_run_deletes_nothing(): void
    {
        $old = $this->enquiry('30 months');

        $this->artisan('ravhold:prune-personal-data', ['--dry-run' => true])
            ->expectsOutput('Would delete 1 enquiries')
            ->assertSuccessful();

        $this->assertModelExists($old);
    }

    public function test_retention_follows_settings_and_rejects_zero(): void
    {
        Setting::put('enquiries.retention_months', 12);
        $e = $this->enquiry('13 months');
        $this->artisan('ravhold:prune-personal-data')->assertSuccessful();
        $this->assertModelMissing($e);

        Setting::put('enquiries.retention_months', 0);
        $recent = $this->enquiry('1 month');
        $this->artisan('ravhold:prune-personal-data')->assertSuccessful();
        $this->assertModelExists($recent);
    }

    public function test_command_is_scheduled_daily(): void
    {
        $events = collect(app(Schedule::class)->events())->map(fn ($e) => $e->command);

        $this->assertTrue($events->contains(fn ($c) => str_contains((string) $c, 'ravhold:prune-personal-data')));
        $this->assertTrue($events->contains(fn ($c) => str_contains((string) $c, 'auth:clear-resets')));
    }
}
