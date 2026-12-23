<?php

namespace App\Mail;

use App\Models\ContactRequest;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Melding bij een nieuw bericht via het contactformulier. */
class NewRequestMail extends Mailable
{
    public function __construct(public ContactRequest $request) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nieuw bericht van '.$this->request->name.($this->request->subject ? ' ('.$this->request->subject.')' : ''),
            replyTo: [new Address($this->request->email, $this->request->name)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.new-request');
    }
}
