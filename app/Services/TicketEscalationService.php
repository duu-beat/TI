<?php

namespace App\Services;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketEscalationRule;
use Carbon\Carbon;

class TicketEscalationService
{
    public function findRule(Ticket $ticket): ?TicketEscalationRule
    {
        $rules = TicketEscalationRule::query()
            ->where('is_active', true)
            ->where('priority', $ticket->priority?->value)
            ->where(function ($query) use ($ticket) {
                $query->where('category', $ticket->category)->orWhere('category', '');
            })
            ->get();

        return $rules->sortByDesc(fn (TicketEscalationRule $rule) => $rule->category !== '' ? 1 : 0)->first();
    }

    public function shouldEscalate(Ticket $ticket, ?Carbon $now = null): bool
    {
        if (!in_array($ticket->status?->value, TicketStatus::openStatuses(), true) || $ticket->is_escalated) {
            return false;
        }

        $now ??= now();
        $rule = $this->findRule($ticket);
        if ($rule) {
            return $now->greaterThanOrEqualTo($ticket->created_at->copy()->addMinutes($rule->escalate_after_minutes));
        }

        return (bool) ($ticket->sla_due_at && $now->greaterThan($ticket->sla_due_at));
    }

    public function escalate(Ticket $ticket, ?TicketEscalationRule $rule = null): void
    {
        $rule ??= $this->findRule($ticket);
        $ticket->update([
            'is_escalated' => true,
            'escalation_rule_id' => $rule?->id,
        ]);
    }
}
