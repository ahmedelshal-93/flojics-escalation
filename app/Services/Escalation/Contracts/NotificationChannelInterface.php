<?php

namespace App\Services\Escalation\Contracts;

use App\Models\Ticket;

interface NotificationChannelInterface
{
    public function send(Ticket $ticket, array $data): bool;
}