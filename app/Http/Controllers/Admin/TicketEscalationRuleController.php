<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TicketEscalationRuleRequest;
use App\Models\TicketEscalationRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TicketEscalationRuleController extends Controller
{
    public function index(): View
    {
        return view('admin.ticket-escalation-rules.index', [
            'rules' => TicketEscalationRule::query()->orderBy('priority')->orderBy('category')->paginate(20),
        ]);
    }

    public function store(TicketEscalationRuleRequest $request): RedirectResponse
    {
        TicketEscalationRule::create($request->validated() + ['is_active' => $request->boolean('is_active')]);
        return back()->with('success', 'Regra de escalonamento criada.');
    }

    public function update(TicketEscalationRuleRequest $request, TicketEscalationRule $ticketEscalationRule): RedirectResponse
    {
        $ticketEscalationRule->update($request->validated() + ['is_active' => $request->boolean('is_active')]);
        return back()->with('success', 'Regra de escalonamento atualizada.');
    }

    public function destroy(TicketEscalationRule $ticketEscalationRule): RedirectResponse
    {
        $ticketEscalationRule->delete();
        return back()->with('success', 'Regra de escalonamento removida.');
    }
}
