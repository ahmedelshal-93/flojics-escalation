<?php

namespace App\Http\Controllers\Api;

use App\Models\Ticket;
use App\Services\Escalation\EscalationService;
use App\Http\Resources\TicketResource;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TicketEscalationController extends Controller
{
    protected EscalationService $escalationService;

    public function __construct(EscalationService $escalationService)
    {
        $this->escalationService = $escalationService;
    }

    public function escalate(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        try {
            $result = $this->escalationService->escalate($ticket);
            return response()->json([
                'message' => 'Ticket escalated successfully.',
                'data' => new TicketResource($result['ticket']),
                'notifications' => $result['notifications'],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 400);
        }
    }

    // إضافة endpoint لجلب التذاكر للواجهة
    public function index()
    {
        $tickets = Ticket::latest()->paginate(20);
        return TicketResource::collection($tickets);
    }
}