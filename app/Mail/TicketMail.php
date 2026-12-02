<?php
namespace App\Mail;

use App\Models\Registration;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class TicketMail extends Mailable
{
    public function __construct(public Registration $registration, public string $qrPng) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Tiket Event: ' . $this->registration->event->title);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.ticket');
    }

    public function attachments(): array
    {
        return [Attachment::fromData(fn () => $this->qrPng, 'tiket-qr.png')->withMime('image/png')];
    }
}
