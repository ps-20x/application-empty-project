<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Appointment $appointment,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('emails.appointment-confirmation.subject', ['name' => $this->appointment->healthProfessional->name]),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.appointment-confirmation',
            with: [
                'medicalProfessionalName' => $this->appointment->healthProfessional->name,
                'date' => $this->appointment->starts_at->format('F j, Y g:i A'),
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
