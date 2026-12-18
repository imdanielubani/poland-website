<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Internal notice of a new application. The CV is deliberately not attached:
 * it stays in private storage and is opened from the dashboard.
 */
final class ApplicationReceived extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public readonly JobApplication $application) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "New job application {$this->application->reference}");
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.application-received', with: [
            'url' => url('/admin/applications/'.$this->application->getKey()),
            'position' => $this->application->vacancy?->title ?? 'Speculative application',
        ]);
    }
}
