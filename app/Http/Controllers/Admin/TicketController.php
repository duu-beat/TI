<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Http\Requests\Admin\UpdateTicketStatusRequest;
use App\Http\Requests\Admin\ReplyTicketRequest as AdminReplyTicketRequest;
use App\Http\Requests\Admin\AssignTicketRequest;
use App\Http\Requests\Admin\MergeTicketRequest;
use App\Enums\TicketStatus;
use App\Http\Requests\ReplyTicketRequest;
use App\Notifications\TicketUpdated;
use App\Actions\Ticket\ReplyToTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use App\Enums\TicketPriority;
use App\Models\CannedResponse;
use App\Models\User;
use App\Services\SlaService;
use App\Services\TicketEscalationService;
use App\Services\DashboardStatsService;
use App\Actions\Ticket\UpdateTicketStatus;
use App\Traits\HandleAttachmentsEnhanced;

class TicketController extends Controller
{
    use HandleAttachmentsEnhanced;

    public function dashboard(DashboardStatsService $statsService)
    {
        // Uma única linha para buscar tudo!
        $data = $statsService->getAdminDashboardData();

        return view('admin.dashboard', $data);
    }

    public function index(Request $request)
    {
        $tickets = Ticket::with(['user', 'assignee', 'tags'])
            ->filter($request->only([
                'search', 'status', 'priority', 'category', 
                'assigned_to', 'tag', 'date_from', 'date_to', 'sla_overdue', 'open_only'
            ]))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $tags = \App\Models\Tag::query()
            ->orderBy('name')
            ->limit(200)
            ->get();
        $admins = User::whereIn('role', ['admin', 'master'])
            ->orderBy('name')
            ->limit(200)
            ->get();
        $statuses = TicketStatus::cases();
        $priorities = TicketPriority::cases();

        return view('admin.tickets.index', compact('tickets', 'tags', 'admins', 'statuses', 'priorities'));
    }

    // ✅ MÉTODO NOVO: KANBAN
    public function kanban()
    {
        // 1. Busca tickets abertos com relacionamentos
        $tickets = Ticket::with(['user', 'assignee', 'tags', 'latestMessage.attachments'])
            ->where('status', '!=', TicketStatus::CLOSED)
            ->latest()
            ->limit(100)
            ->get();

        // 2. Agrupa por status
        $groupedTickets = $tickets->groupBy(fn($ticket) => $ticket->status->value);

        // 3. Status possíveis
        $statuses = TicketStatus::cases();

        return view('admin.tickets.kanban', compact('groupedTickets', 'statuses'));
    }

    public function show(Ticket $ticket)
    {
        // Carrega os relacionamentos necessários
        $ticket->load(['user', 'messages.user', 'messages.attachments', 'assignee', 'checklists.completedBy', 'escalationEvents.rule']);

        $clientHistory = [
            'total_tickets' => Ticket::where('user_id', $ticket->user_id)->count(),
            'last_ticket' => Ticket::where('user_id', $ticket->user_id)
                ->where('id', '!=', $ticket->id)
                ->latest()
                ->first(),
        ];

        $cannedResponses = CannedResponse::query()
            ->latest()
            ->limit(100)
            ->get();
        $admins = User::whereIn('role', ['admin', 'master'])
            ->orderBy('name')
            ->limit(200)
            ->get();

        return view('admin.tickets.show', compact('ticket', 'clientHistory', 'cannedResponses', 'admins'));
    }

    /**
     * ✅ MÉTODO NOVO: Alternar status de item do checklist
     */
    public function toggleChecklistItem(Ticket $ticket, \App\Models\TicketChecklist $item)
    {
        $this->authorize('update', $ticket);
        $item = $ticket->checklists()->findOrFail($item->id);

        $item->update([
            'is_completed' => !$item->is_completed,
            'completed_at' => !$item->is_completed ? now() : null,
            'completed_by' => !$item->is_completed ? auth()->id() : null,
        ]);

        return response()->json([
            'success' => true,
            'is_completed' => $item->is_completed,
            'completed_by' => $item->is_completed ? auth()->user()->name : null,
            'completed_at' => $item->is_completed ? $item->completed_at->format('d/m/Y H:i') : null,
        ]);
    }

    public function updateStatus(UpdateTicketStatusRequest $request, Ticket $ticket, UpdateTicketStatus $updater)
    {
        $this->authorize('update', $ticket);
        $validated = $request->validated();

        \Illuminate\Support\Facades\DB::transaction(function () use ($ticket, $validated, $updater) {
            $oldStatus = $ticket->status->label();
            $updater->execute($ticket, TicketStatus::from($validated['status']));
            $newStatus = $ticket->status->label();

            $ticket->messages()->create([
                'user_id' => auth()->id(),
                'is_internal' => true,
                'message' => "⚡ alterou o status de **{$oldStatus}** para **{$newStatus}**."
            ]);
        });

        return back()->with('success', 'Status atualizado.');
    }

    public function reply(AdminReplyTicketRequest $request, Ticket $ticket, ReplyToTicket $replier)
    {
        $this->authorize('update', $ticket);
        $validated = $request->validated();

        if ($request->boolean('is_internal')) {
            \Illuminate\Support\Facades\DB::transaction(function () use ($ticket, $validated, $request) {
                $message = $ticket->messages()->create([
                    'user_id' => auth()->id(),
                    'message' => $validated['message'],
                    'is_internal' => true,
                    'time_spent' => (int) ($validated['time_spent'] ?? 0),
                ]);

                $this->processAttachmentsEnhanced($request, $message);
                
                // Disparar evento para tempo real
                event(new \App\Events\TicketMessageSent($message));
            });

            return back()->with('success', 'Nota interna adicionada.');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $ticket, $validated, $replier) {
            $message = $replier->execute($request->user(), $ticket, $validated, $request);
            
            // Disparar evento para tempo real
            event(new \App\Events\TicketMessageSent($message));

            if ($ticket->status !== TicketStatus::RESOLVED && $ticket->status !== TicketStatus::CLOSED) {
                $ticket->update(['status' => TicketStatus::WAITING_CLIENT]);
            }
        });

        return back()->with('success', 'Resposta enviada!');
    }

    public function report(SlaService $slaService)
    {
        $tickets = Ticket::with(['user', 'assignee'])->latest()->limit(500)->get();
        $stats = $slaService->getSlaStats();
        
        return view('admin.reports.tickets', compact('tickets', 'stats'));
    }

    public function escalate(Ticket $ticket, TicketEscalationService $escalationService)
    {
        $this->authorize('update', $ticket);
        \Illuminate\Support\Facades\DB::transaction(function () use ($ticket, $escalationService) {
            $ticket->update(['is_escalated' => true]);
            $notifiables = $escalationService->recipientsFor($ticket->fresh(['assignee']), null, User::ROLE_MASTER);
            $escalationService->recordEvent($ticket, null, $notifiables, 'manual', User::ROLE_MASTER);

            $ticket->messages()->create([
                'user_id' => auth()->id(),
                'is_internal' => true,
                'message' => "🚨 **ESCALONOU** este chamado para a equipe de Segurança."
            ]);
            Notification::send($notifiables, new TicketUpdated($ticket, 'sla_breached', User::ROLE_MASTER));
        });

        return back()->with('success', 'Escalonado com sucesso.');
    }

    public function assign(AssignTicketRequest $request, Ticket $ticket)
    {
        $this->authorize('update', $ticket);
        $validated = $request->validated();

        \Illuminate\Support\Facades\DB::transaction(function () use ($validated, $ticket) {
            $user = User::findOrFail($validated['assigned_to']);
            $ticket->update(['assigned_to' => $validated['assigned_to']]);

            $ticket->messages()->create([
                'user_id' => auth()->id(),
                'is_internal' => true,
                'message' => "👤 atribuiu este chamado para **{$user->name}**."
            ]);
        });

        return back()->with('success', 'Chamado atribuído.');
    }

    public function merge(MergeTicketRequest $request, Ticket $ticket)
    {
        $this->authorize('update', $ticket);
        $targetTicket = Ticket::findOrFail($request->validated()['target_ticket_id']);

        if ($targetTicket->id === $ticket->id) {
            return back()->with('error', 'Não pode fundir o chamado com ele mesmo.');
        }

        if ($targetTicket->user_id !== $ticket->user_id) {
            return back()->with('error', 'Só é permitido fundir chamados do mesmo cliente.');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($ticket, $targetTicket) {
            $ticket->messages()->update(['ticket_id' => $targetTicket->id]);
            
            $targetTicket->messages()->create([
                'user_id' => auth()->id(),
                'message' => "Sistema: As mensagens do chamado #{$ticket->id} foram movidas para cá.",
                'is_internal' => true,
            ]);

            $ticket->update(['status' => TicketStatus::CLOSED]);
        });

        return redirect()->route('admin.tickets.show', $targetTicket)
            ->with('success', "Chamados fundidos.");
    }

    // Busca Global para o Spotlight
    public function globalSearch(Request $request)
    {
        $query = trim((string) $request->query('query', ''));

        if (mb_strlen($query) < 2) {
            return response()->json([]);
        }

        $query = mb_substr($query, 0, 80);

        // Busca Tickets
        $tickets = Ticket::query()
            ->select(['id', 'user_id', 'subject', 'status'])
            ->where(function ($ticketQuery) use ($query) {
                $ticketQuery->where('id', 'like', "%{$query}%")
                    ->orWhere('subject', 'like', "%{$query}%");
            })
            ->with('user:id,name')
            ->orderByDesc('id')
            ->limit(5)
            ->get()
            ->map(function($ticket) {
                return [
                    'type' => 'ticket',
                    'id' => $ticket->id,
                    'title' => "#{$ticket->id} - {$ticket->subject}",
                    'subtitle' => $ticket->user->name . ' • ' . $ticket->status->label(),
                    'url' => route('admin.tickets.show', $ticket),
                    'icon' => 'ticket'
                ];
            });

        // Busca Usuários (Limitado a Master na busca global para segurança)
        $users = $request->user()->isMaster()
            ? User::query()
                ->select(['id', 'name', 'email'])
                ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%");
                })
                ->orderBy('name')
                ->limit(3)
                ->get()
            ->map(function($user) {
                return [
                    'type' => 'user',
                    'id' => $user->id,
                    'title' => $user->name,
                    'subtitle' => $user->email,
                    'url' => route('master.users.index'),
                    'icon' => 'user'
                ];
            })
            : collect();

        return response()->json($tickets->merge($users));
    }
}
