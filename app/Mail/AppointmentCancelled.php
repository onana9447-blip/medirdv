<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentCancelled extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Appointment $appointment, public string $cancelledBy = 'doctor')
    {
        $this->appointment->loadMissing(['doctor.user', 'doctor.specialty', 'patient']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre rendez-vous a été annulé — MediRendezVous',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.appointment-cancelled',
            text: 'emails.appointment-cancelled-text',
        );
    }
}
