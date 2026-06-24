<?php

namespace App\Services\Escalation\Channels;

use App\Models\Ticket;
use App\Services\Escalation\Contracts\NotificationChannelInterface;
use Illuminate\Support\Facades\Mail;
use App\Mail\TicketEscalatedMail;

class EmailChannel implements NotificationChannelInterface
{
    public function send(Ticket $ticket, array $data): bool
    {
        try {
            $recipient = $ticket->customer->email ?? config('mail.from.address');
            Mail::to($recipient)->send(new TicketEscalatedMail($ticket, $data));
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}