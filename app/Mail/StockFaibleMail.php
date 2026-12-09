<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StockFaibleMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $organizationName,
        public array $articles
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Alerte stock faible — '.$this->count().' article(s) sous le seuil',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.stock_faible',
        );
    }

    private function count(): int
    {
        return count($this->articles);
    }
}
