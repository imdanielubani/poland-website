<?php

declare(strict_types=1);

namespace App\Services;

use App\Mail\ApplicationReceived;
use App\Models\JobApplication;
use App\Support\FormGuard;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

final class JobApplicationService
{
    public const DISK = 'local';

    /** @param array<string, mixed> $data validated input */
    public function submit(array $data, UploadedFile $cv, ?string $ip): JobApplication
    {
        $extension = strtolower($cv->getClientOriginalExtension()) === 'pdf' ? 'pdf' : 'docx';
        $path = 'applications/'.now()->format('Y/m').'/'.Str::uuid()->toString().'.'.$extension;
        Storage::disk(self::DISK)->putFileAs(dirname($path), $cv, basename($path));

        try {
            $application = DB::transaction(function () use ($data, $cv, $path, $extension, $ip): JobApplication {
                $application = new JobApplication([
                    'category' => $data['category'] ?? null,
                    'full_name' => $data['full_name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'] ?? null,
                    'message' => $data['message'] ?? null,
                    'future_recruitment_consent' => (bool) ($data['future_recruitment_consent'] ?? false),
                ]);
                $application->forceFill([
                    'vacancy_id' => $data['vacancy_id'] ?? null,
                    'reference' => 'RHA-'.now()->format('Y').'-'.Str::upper(Str::random(6)),
                    'cv_path' => $path,
                    'cv_original_name' => Str::limit(preg_replace('/[^\pL\pN ._-]/u', '', $cv->getClientOriginalName()) ?: 'cv.'.$extension, 180, ''),
                    'cv_mime' => $extension === 'pdf' ? 'application/pdf' : 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'cv_size' => $cv->getSize(),
                    'consent_at' => now(),
                    'status' => 'received',
                    'ip_hash' => FormGuard::hashIp($ip),
                ])->save();

                return $application;
            });
        } catch (Throwable $e) {
            Storage::disk(self::DISK)->delete($path); // no orphaned CVs

            throw $e;
        }

        $this->notify($application);

        return $application;
    }

    public function delete(JobApplication $application): void
    {
        Storage::disk(self::DISK)->delete($application->cv_path);
        $application->delete();
    }

    private function notify(JobApplication $application): void
    {
        $to = config('company.notify_address');
        if (! $to) {
            return;
        }
        try {
            Mail::to($to)->queue(new ApplicationReceived($application));
        } catch (Throwable $e) {
            Log::error('Application notification could not be queued.', ['reference' => $application->reference, 'error' => $e->getMessage()]);
        }
    }
}
