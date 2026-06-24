<?php

namespace App\Services\Escalation;

use App\Models\Ticket;
use App\Models\Escalation;
use App\Services\Escalation\Contracts\NotificationChannelInterface;
use Illuminate\Support\Facades\Auth;

class NotificationDispatcher
{
    protected array $channels = [];

    public function registerChannel(string $name, NotificationChannelInterface $channel): void
    {
        $this->channels[$name] = $channel;
    }

    public function dispatch(Ticket $ticket, array $data, int $maxAttempts = 3): array
    {
        $results = [];

        foreach ($this->channels as $channelName => $channel) {
            $attempt = 0;
            $success = false;
            $errorMessage = null;

            while ($attempt < $maxAttempts && !$success) {
                $attempt++;
                try {
                    $success = $channel->send($ticket, $data);
                    if (!$success) {
                        $errorMessage = "Channel returned false";
                    }
                } catch (\Exception $e) {
                    $success = false;
                    $errorMessage = $e->getMessage();
                }

                $this->logAttempt($ticket, $channelName, $attempt, $success, $errorMessage);

                if (!$success && $attempt < $maxAttempts) {
                    sleep(1); // انتظار ثانية قبل إعادة المحاولة
                }
            }

            $results[$channelName] = [
                'status' => $success ? 'success' : 'failed',
                'attempts' => $attempt,
                'error' => $errorMessage,
            ];
        }

        return $results;
    }

    protected function logAttempt(Ticket $ticket, string $channel, int $attempt, bool $success, ?string $error): void
    {
        Escalation::updateOrCreate(
            [
                'ticket_id' => $ticket->id,
                'channel' => $channel,
            ],
            [
                'escalated_by' => Auth::id() ?? 1,
                'escalated_at' => now(),
                'status' => $success ? 'success' : 'failed',
                'attempts' => $attempt,
                'last_attempt_at' => now(),
                'error_message' => $error,
            ]
        );
    }
}