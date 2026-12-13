<?php

namespace App\Mail;

use App\Models\Alert;
use App\Services\Flights\PriceQuote;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PriceAlertMail extends Mailable
{
    public function __construct(public Alert $alert, public PriceQuote $quote)
    {
    }

    public function envelope(): Envelope
    {
        $preco = number_format($this->quote->price, 2, ',', '.');

        return new Envelope(
            subject: "Passagem {$this->alert->origin} → {$this->alert->destination} por R$ {$preco}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.price-alert',
            with: ['url' => route('alerts.show', $this->alert)],
        );
    }
}
