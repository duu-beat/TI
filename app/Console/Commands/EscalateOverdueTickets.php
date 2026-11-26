<?php

namespace App\Console\Commands;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use App\Services\TicketEscalationService;
use App\Notifications\TicketUpdated;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class EscalateOverdueTickets extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tickets:escalate-overdue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Identifica chamados elegíveis e realiza o escalonamento automático.';

    /**
     * Execute the console command.
     */
    public function handle(TicketEscalationService $escalationService): int
    {
        $this->processOverdueTickets($escalationService);
        $this->processSlaWarnings();
        return self::SUCCESS;
    }

    /**
     * Processa chamados que já venceram o SLA
     */
    private function processOverdueTickets(TicketEscalationService $escalationService)
    {
        $candidates = Ticket::query()
            ->whereIn('status', TicketStatus::openStatuses())
            ->where('is_escalated', false)
            ->get();
        $overdueTickets = $candidates->filter(fn (Ticket $ticket) => $escalationService->shouldEscalate($ticket));

        if ($overdueTickets->isEmpty()) {
            $this->info('Nenhum chamado elegível para escalação encontrado.');
            return;
        }

        $this->info("Escalonando {$overdueTickets->count()} chamados...");

        foreach ($overdueTickets as $ticket) {
            DB::transaction(function () use ($ticket, $escalationService) {
                $rule = $escalationService->findRule($ticket);
                $escalationService->escalate($ticket, $rule);
                $target = $rule?->target_role === 'master' ? 'Segurança' : 'equipe administrativa';

                $ticket->messages()->create([
                    'user_id' => null,
                    'is_internal' => true,
                    'message' => "🚨 **SISTEMA**: Regra de escalonamento aplicada. Chamado encaminhado para {$target}.",
                ]);

                $notifiables = $escalationService->recipientsFor($ticket->fresh(['assignee']), $rule);
                $escalationService->recordEvent($ticket, $rule, $notifiables);
                Notification::send($notifiables, new TicketUpdated($ticket, 'sla_breached', $rule?->target_role));
            });
            $this->line("- Chamado #{$ticket->id} escalonado.");
        }
    }

    /**
     * Processa avisos preventivos para chamados próximos do vencimento
     */
    private function processSlaWarnings()
    {
        $slaService = app(\App\Services\SlaService::class);
        
        // Busca chamados que ainda não venceram, mas estão em status de 'warning'
        $openTickets = Ticket::query()
            ->whereIn('status', TicketStatus::openStatuses())
            ->whereNotNull('sla_due_at')
            ->where('sla_due_at', '>', now())
            ->where('sla_warning_sent', false)
            ->get();

        $warningCount = 0;
        foreach ($openTickets as $ticket) {
            if ($slaService->getSlaStatus($ticket) === 'warning') {
                $ticket->update(['sla_warning_sent' => true]);
                
                // Notificar responsável (se houver) ou todos os admins
                $notifiables = $ticket->assigned_to 
                    ? collect([$ticket->assignee]) 
                    : User::admins()->get();

                Notification::send($notifiables, new TicketUpdated($ticket, 'sla_warning'));
                $warningCount++;
            }
        }

        if ($warningCount > 0) {
            $this->info("Enviados {$warningCount} avisos preventivos de SLA.");
        }
    }
}
