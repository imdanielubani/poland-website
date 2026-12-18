<?php

declare(strict_types=1);

namespace App\Services;

use App\Mail\EnquiryReceived;
use App\Models\Enquiry;
use App\Models\Setting;
use App\Support\FormGuard;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

final class EnquiryService
{
    /**
     * Stores a validated enquiry and queues the internal notification.
     *
     * @param  array<string, mixed>  $data  validated input
     */
    public function submit(array $data, ?string $ip, ?string $userAgent): Enquiry
    {
        $enquiry = DB::transaction(function () use ($data, $ip, $userAgent): Enquiry {
            $enquiry = new Enquiry([
                'full_name' => $data['full_name'],
                'company' => $data['company'] ?: null,
                'email' => $data['email'],
                'subject' => $data['subject'],
                'business_area' => $data['business_area'],
                'message' => $data['message'],
            ]);
            $enquiry->forceFill([
                'reference' => $this->nextReference(),
                'consent_at' => now(),
                'privacy_version' => (string) Setting::get('privacy.version', 'unversioned'),
                'status' => 'new',
                'ip_hash' => FormGuard::hashIp($ip),
                'user_agent' => Str::limit((string) $userAgent, 250, ''),
            ])->save();

            return $enquiry;
        });

        $this->notify($enquiry);

        return $enquiry;
    }

    private function nextReference(): string
    {
        $year = now()->year;
        $count = Enquiry::query()->whereYear('created_at', $year)->lockForUpdate()->count() + 1;
        do {
            $reference = sprintf('RH-%d-%04d', $year, $count++);
        } while (Enquiry::query()->where('reference', $reference)->exists());

        return $reference;
    }

    /** A mail failure must never lose the enquiry: it is already stored and visible in the dashboard. */
    private function notify(Enquiry $enquiry): void
    {
        $to = config('company.notify_address');
        if (! $to) {
            return;
        }
        try {
            Mail::to($to)->queue(new EnquiryReceived($enquiry));
        } catch (Throwable $e) {
            Log::error('Enquiry notification could not be queued.', ['reference' => $enquiry->reference, 'error' => $e->getMessage()]);
        }
    }
}
