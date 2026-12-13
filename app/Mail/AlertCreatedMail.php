<?php

namespace App\Mail;

use App\Models\Alert;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class AlertCreatedMail extends Mailable
{
    public function __construct(public Alert $alert)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Alerta criado: {$this->alert->origin} → {$this->alert->destination}");
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.alert-created',
            with: ['url' => route('alerts.show', $this->alert)],
        );
    }
}
