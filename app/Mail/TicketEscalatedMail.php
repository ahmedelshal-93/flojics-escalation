<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketEscalatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Ticket $ticket;
    public array $data;

    public function __construct(Ticket $ticket, array $data)
    {
        $this->ticket = $ticket;
        $this->data = $data;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Ticket #{$this->ticket->id} Escalated",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.ticket_escalated',
            with: [
                'ticket' => $this->ticket,
                'escalated_at' => $this->data['escalated_at'],
            ]
        );
    }
}