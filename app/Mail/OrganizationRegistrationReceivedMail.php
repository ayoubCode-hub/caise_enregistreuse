<?php

namespace App\Mail;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrganizationRegistrationReceivedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Organization $organization,
        public User $admin
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre demande d’inscription sur CaissePro a bien été reçue',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.organization_received',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
