<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReservationRequestReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Reservation $reservation) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New car rental reservation request #'.$this->reservation->id,
            replyTo: [
                new Address($this->reservation->email, $this->reservation->customer_name),
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reservation-request',
            text: 'emails.reservation-request-text',
        );
    }
}
