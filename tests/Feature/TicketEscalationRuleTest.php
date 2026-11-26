<?php

namespace Tests\Feature;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketEscalationRule;
use App\Models\User;
use App\Services\TicketEscalationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class TicketEscalationRuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_specific_category_rule_has_precedence_over_generic_priority_rule(): void
    {
        $generic = TicketEscalationRule::create(['priority' => TicketPriority::HIGH, 'category' => '', 'escalate_after_minutes' => 240, 'target_role' => 'admin', 'is_active' => true]);
        $specific = TicketEscalationRule::create(['priority' => TicketPriority::HIGH, 'category' => 'Hardware', 'escalate_after_minutes' => 60, 'target_role' => 'master', 'is_active' => true]);
        $ticket = Ticket::factory()->create(['priority' => TicketPriority::HIGH, 'category' => 'Hardware']);

        $this->assertSame($specific->id, app(TicketEscalationService::class)->findRule($ticket)->id);
        $this->assertNotSame($generic->id, $specific->id);
    }

    public function test_inactive_rule_is_ignored_and_fallback_uses_sla(): void
    {
        TicketEscalationRule::create(['priority' => TicketPriority::HIGH, 'category' => '', 'escalate_after_minutes' => 1, 'target_role' => 'admin', 'is_active' => false]);
        $ticket = Ticket::factory()->create(['priority' => TicketPriority::HIGH, 'created_at' => now()->subHours(3), 'sla_due_at' => now()->addHour()]);
        $service = app(TicketEscalationService::class);

        $this->assertNull($service->findRule($ticket));
        $this->assertFalse($service->shouldEscalate($ticket));
        $ticket->update(['sla_due_at' => now()->subMinute()]);
        $this->assertTrue($service->shouldEscalate($ticket->fresh()));
    }

    public function test_resolved_ticket_is_never_escalated(): void
    {
        $ticket = Ticket::factory()->create(['status' => TicketStatus::RESOLVED, 'sla_due_at' => now()->subHour()]);
        $this->assertFalse(app(TicketEscalationService::class)->shouldEscalate($ticket));
    }

    public function test_admin_can_create_rule_and_client_cannot_access_crud(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $client = User::factory()->create(['role' => User::ROLE_CLIENT]);
        $payload = ['priority' => 'high', 'category' => 'Hardware', 'escalate_after_minutes' => 120, 'target_role' => 'master', 'is_active' => '1'];

        $this->actingAs($admin)->post(route('admin.regras-escalonamento.store'), $payload)->assertSessionHas('success');
        $this->assertDatabaseHas('ticket_escalation_rules', ['priority' => 'high', 'category' => 'Hardware', 'escalate_after_minutes' => 120]);
        $this->actingAs($client)->get(route('admin.regras-escalonamento.index'))->assertForbidden();
    }

    public function test_same_priority_and_category_cannot_be_duplicated(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        TicketEscalationRule::create(['priority' => TicketPriority::MEDIUM, 'category' => '', 'escalate_after_minutes' => 30, 'target_role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)->post(route('admin.regras-escalonamento.store'), ['priority' => 'medium', 'category' => '', 'escalate_after_minutes' => 60, 'target_role' => 'admin', 'is_active' => '1'])->assertSessionHasErrors('category');
    }

    public function test_command_applies_rule_once_and_does_not_repeat_escalation(): void
    {
        Notification::fake();
        $rule = TicketEscalationRule::create(['priority' => TicketPriority::HIGH, 'category' => 'Hardware', 'escalate_after_minutes' => 60, 'target_role' => 'admin', 'is_active' => true]);
        $ticket = Ticket::factory()->create(['priority' => TicketPriority::HIGH, 'category' => 'Hardware', 'created_at' => now()->subHours(2)]);

        $this->artisan('tickets:escalate-overdue')->assertSuccessful();
        $ticket->refresh();
        $this->assertTrue($ticket->is_escalated);
        $this->assertSame($rule->id, $ticket->escalation_rule_id);
        $this->assertDatabaseCount('ticket_messages', 1);
        $this->assertDatabaseHas('ticket_escalation_events', [
            'ticket_id' => $ticket->id,
            'ticket_escalation_rule_id' => $rule->id,
            'target_role' => 'admin',
            'trigger' => 'automatic',
            'recipient_count' => 0,
        ]);

        $this->artisan('tickets:escalate-overdue')->assertSuccessful();
        $this->assertDatabaseCount('ticket_messages', 1);
        $this->assertDatabaseCount('ticket_escalation_events', 1);
    }

    public function test_escalation_recipients_include_only_target_profile_and_assignee(): void
    {
        $master = User::factory()->create(['role' => User::ROLE_MASTER]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $otherAdmin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $rule = TicketEscalationRule::create(['priority' => TicketPriority::HIGH, 'category' => '', 'escalate_after_minutes' => 60, 'target_role' => 'master', 'is_active' => true]);
        $ticket = Ticket::factory()->create(['priority' => TicketPriority::HIGH, 'assigned_to' => $admin->id]);

        $recipients = app(TicketEscalationService::class)->recipientsFor($ticket->fresh(['assignee']), $rule);

        $this->assertEqualsCanonicalizing([$master->id, $admin->id], $recipients->pluck('id')->all());
        $this->assertNotContains($otherAdmin->id, $recipients->pluck('id')->all());
    }
}
