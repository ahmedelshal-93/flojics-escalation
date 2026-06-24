<?php

namespace App\Services\Escalation\Channels;

use App\Models\Ticket;
use App\Services\Escalation\Contracts\NotificationChannelInterface;
use Illuminate\Support\Facades\Http;

class SlackChannel implements NotificationChannelInterface
{
    protected string $webhookUrl;

    public function __construct()
    {
        $this->webhookUrl = config('services.slack.webhook_url', '');
    }

    public function send(Ticket $ticket, array $data): bool
    {
        if (empty($this->webhookUrl)) {
            return false;
        }

        try {
            $message = [
                'text' => "🚨 *Ticket Escalated*\nID: {$ticket->id}\nSubject: {$ticket->subject}\nPriority: {$ticket->priority}\nStatus: escalated\nEscalated at: {$data['escalated_at']}"
            ];

            $response = Http::timeout(5)->post($this->webhookUrl, $message);
            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }
}