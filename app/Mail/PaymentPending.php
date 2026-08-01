<?php
// app/Mail/PaymentPending.php

namespace App\Mail;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentPending extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Application $application)
    {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Payment Pending - ' . $this->application->application_reference,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.payment-pending',
            with: [
                'student' => $this->application->student,
                'application' => $this->application,
                'reference' => $this->application->application_reference,
                'transaction_reference' => $this->application->transaction_reference,
                'payment_method' => $this->application->payment_method
            ]
        );
    }
}