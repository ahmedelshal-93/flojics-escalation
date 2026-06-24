<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Escalation extends Model
{
    use HasFactory;
    protected $fillable = [
        'ticket_id', 'escalated_by', 'escalated_at', 'channel',
        'status', 'attempts', 'last_attempt_at', 'error_message'
    ];

    protected $casts = [
        'escalated_at' => 'datetime',
        'last_attempt_at' => 'datetime',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function escalatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'escalated_by');
    }
}