<?php

namespace App\Mail;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrganizationApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Organization $organization,
        public User $admin
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Félicitations ! Votre organisation '.$this->organization->name.' a été activée',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.organization_approved',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
