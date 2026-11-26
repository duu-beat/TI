<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketEscalationEvent extends Model
{
    protected $fillable = [
        'ticket_id',
        'ticket_escalation_rule_id',
        'target_role',
        'trigger',
        'recipient_count',
        'recipient_snapshot',
        'rule_snapshot',
        'triggered_at',
    ];

    protected $casts = [
        'recipient_snapshot' => 'array',
        'rule_snapshot' => 'array',
        'recipient_count' => 'integer',
        'triggered_at' => 'datetime',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function rule(): BelongsTo
    {
        return $this->belongsTo(TicketEscalationRule::class, 'ticket_escalation_rule_id');
    }

    public function getTargetLabelAttribute(): string
    {
        return $this->target_role === 'master' ? 'Segurança / Master' : 'Administradores';
    }

    public function getTriggerLabelAttribute(): string
    {
        return match ($this->trigger) {
            'manual' => 'Escalação manual',
            default => 'Escalação automática',
        };
    }
}
