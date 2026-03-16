<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactAutoReply extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $data) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Thank you for reaching out to Nové Interiors',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-autoreply',
            with: ['data' => $this->data],
        );
    }
}
