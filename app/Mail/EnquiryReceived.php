<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Enquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Internal notification of a new enquiry. Sent only to the configured company
 * address — never to the address typed into the form — so the form cannot be
 * used to send mail to third parties.
 */
final class EnquiryReceived extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public readonly Enquiry $enquiry) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "New enquiry {$this->enquiry->reference}: ".str($this->enquiry->subject)->limit(80),
            replyTo: [new Address($this->enquiry->email, $this->enquiry->full_name)],
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.enquiry-received', with: [
            'url' => url('/admin/enquiries/'.$this->enquiry->getKey()),
        ]);
    }
}
