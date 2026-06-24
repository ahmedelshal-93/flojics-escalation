<?php

namespace App\Services\Escalation;

use App\Models\Ticket;
use App\Services\Escalation\Channels\EmailChannel;
use App\Services\Escalation\Channels\SlackChannel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class EscalationService
{
    protected NotificationDispatcher $dispatcher;

    public function __construct(NotificationDispatcher $dispatcher)
    {
        $this->dispatcher = $dispatcher;
        
        
        $this->dispatcher->registerChannel('email', resolve(EmailChannel::class));
        $this->dispatcher->registerChannel('slack', resolve(SlackChannel::class));
    }

    public function escalate(Ticket $ticket): array
    {
        if ($ticket->status === 'escalated') {
            throw new \Exception('Ticket already escalated.');
        }

        DB::beginTransaction();
        try {
            $ticket->status = 'escalated';
            $ticket->escalated_at = now();
            $ticket->save();

            $data = [
                'escalated_at' => $ticket->escalated_at->toDateTimeString(),
                'escalated_by' => Auth::id(),
            ];

            $notificationResults = $this->dispatcher->dispatch($ticket, $data, 3);

            DB::commit();

            return [
                'success' => true,
                'ticket' => $ticket->fresh(),
                'notifications' => $notificationResults,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}