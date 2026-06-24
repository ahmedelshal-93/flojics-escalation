<?php

use App\Http\Controllers\Api\TicketEscalationController;
use Illuminate\Support\Facades\Route;

Route::get('/tickets', [TicketEscalationController::class, 'index']);
Route::post('/tickets/{id}/escalate', [TicketEscalationController::class, 'escalate']);