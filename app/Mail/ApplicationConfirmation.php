<?php
// app/Mail/ApplicationConfirmation.php

namespace App\Mail;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicationConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Application $application)
    {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Application Confirmed - ' . $this->application->application_reference,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.application-confirmation',
            with: [
                'student' => $this->application->student,
                'application' => $this->application,
                'reference' => $this->application->application_reference,
                'payment_verified_at' => $this->application->payment_confirmed_at ?? $this->application->payment_verified_at ?? now()
            ]
        );
    }
}