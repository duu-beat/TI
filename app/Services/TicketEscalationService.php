<?php

namespace App\Services;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketEscalationRule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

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

    public function recipientsFor(Ticket $ticket, ?TicketEscalationRule $rule, ?string $targetRole = null): Collection
    {
        $targetRole ??= $rule?->target_role ?? User::ROLE_ADMIN;
        $recipients = User::query()
            ->where('role', $targetRole)
            ->get();

        if ($ticket->assigned_to && $ticket->relationLoaded('assignee') && $ticket->assignee) {
            $recipients = $recipients->push($ticket->assignee);
        } elseif ($ticket->assigned_to) {
            $assignee = User::find($ticket->assigned_to);
            if ($assignee) {
                $recipients = $recipients->push($assignee);
            }
        }

        return $recipients->unique('id')->values();
    }

    public function recordEvent(
        Ticket $ticket,
        ?TicketEscalationRule $rule,
        Collection $recipients,
        string $trigger = 'automatic',
        ?string $targetRole = null,
    ): void {
        $targetRole ??= $rule?->target_role ?? User::ROLE_ADMIN;
        $ticket->escalationEvents()->create([
            'ticket_escalation_rule_id' => $rule?->id,
            'target_role' => $targetRole,
            'trigger' => $trigger,
            'recipient_count' => $recipients->count(),
            'recipient_snapshot' => $recipients->map(fn (User $recipient) => [
                'id' => $recipient->id,
                'name' => $recipient->name,
                'email' => $recipient->email,
                'role' => $recipient->role,
            ])->values()->all(),
            'rule_snapshot' => $rule ? [
                'priority' => $rule->priority->value,
                'category' => $rule->category,
                'escalate_after_minutes' => $rule->escalate_after_minutes,
                'target_role' => $rule->target_role,
            ] : null,
            'triggered_at' => now(),
        ]);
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
