<?php

namespace App\Mail;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicationStatusUpdate extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Application $application)
    {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Application Status Updated - ' . $this->application->application_reference,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.application-status-update',
            with: [
                'student' => $this->application->student,
                'application' => $this->application,
                'status' => ucfirst($this->application->status),
                'feedback' => $this->application->university_feedback
            ]
        );
    }
}