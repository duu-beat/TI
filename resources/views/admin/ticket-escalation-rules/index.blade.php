<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl text-white">Regras de escalonamento</h2>
                <p class="mt-1 text-xs text-slate-400">Defina quando chamados devem ser encaminhados automaticamente.</p>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-300">{{ $errors->first() }}</div>
        @endif

        <section class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
            <h3 class="mb-5 text-lg font-bold text-white">Nova regra</h3>
            <form method="POST" action="{{ route('admin.regras-escalonamento.store') }}" class="grid gap-4 md:grid-cols-5">
                @csrf
                <select name="priority" required class="rounded-xl border-white/10 bg-slate-950 text-sm text-white">
                    <option value="">Prioridade</option>
                    @foreach(\App\Enums\TicketPriority::cases() as $priority)<option value="{{ $priority->value }}">{{ $priority->label() }}</option>@endforeach
                </select>
                <input name="category" placeholder="Categoria (vazio = todas)" class="rounded-xl border-white/10 bg-slate-950 text-sm text-white">
                <input type="number" name="escalate_after_minutes" min="1" max="43200" required placeholder="Minutos até escalar" class="rounded-xl border-white/10 bg-slate-950 text-sm text-white">
                <select name="target_role" required class="rounded-xl border-white/10 bg-slate-950 text-sm text-white"><option value="admin">Administradores</option><option value="master">Segurança / Master</option></select>
                <button class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-bold text-white hover:bg-indigo-500">Adicionar regra</button>
            </form>
        </section>

        <section class="overflow-hidden rounded-2xl border border-white/10 bg-slate-900/60">
            <div class="overflow-x-auto"><table class="min-w-full text-left text-sm text-slate-300">
                <thead class="border-b border-white/10 bg-white/[0.03] text-xs uppercase tracking-wider text-slate-500"><tr><th class="px-6 py-4">Escopo</th><th class="px-6 py-4">Prazo</th><th class="px-6 py-4">Destino</th><th class="px-6 py-4">Status</th><th class="px-6 py-4 text-right">Ação</th></tr></thead>
                <tbody class="divide-y divide-white/5">
                @forelse($rules as $rule)
                    <form id="update-rule-{{ $rule->id }}" method="POST" action="{{ route('admin.regras-escalonamento.update', $rule) }}">@csrf @method('PUT')</form><tr><td class="px-6 py-4"><strong class="text-white">{{ $rule->priority->label() }}</strong><input form="update-rule-{{ $rule->id }}" name="category" value="{{ $rule->category }}" placeholder="Todas as categorias" class="mt-2 w-40 rounded-lg border-white/10 bg-slate-950 text-xs text-white"><input form="update-rule-{{ $rule->id }}" type="hidden" name="priority" value="{{ $rule->priority->value }}"></td><td class="px-6 py-4"><input form="update-rule-{{ $rule->id }}" type="number" name="escalate_after_minutes" value="{{ $rule->escalate_after_minutes }}" min="1" max="43200" class="w-24 rounded-lg border-white/10 bg-slate-950 text-xs text-white"></td><td class="px-6 py-4"><select form="update-rule-{{ $rule->id }}" name="target_role" class="rounded-lg border-white/10 bg-slate-950 text-xs text-white"><option value="admin" @selected($rule->target_role === 'admin')>Administradores</option><option value="master" @selected($rule->target_role === 'master')>Segurança / Master</option></select></td><td class="px-6 py-4"><label class="text-xs"><input form="update-rule-{{ $rule->id }}" type="checkbox" name="is_active" value="1" @checked($rule->is_active)> Ativa</label></td><td class="px-6 py-4 text-right"><button form="update-rule-{{ $rule->id }}" class="mr-3 text-indigo-300 hover:text-indigo-200">Salvar</button><form class="inline" method="POST" action="{{ route('admin.regras-escalonamento.destroy', $rule) }}" onsubmit="return confirm('Remover esta regra?')">@csrf @method('DELETE')<button class="text-red-300 hover:text-red-200">Remover</button></form></td></tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-10 text-center text-slate-500">Nenhuma regra cadastrada. Sem regra específica, o SLA atual continua sendo usado como fallback.</td></tr>
                @endforelse
                </tbody>
            </table></div>
            <div class="p-4">{{ $rules->links() }}</div>
        </section>
    </div>
</x-app-layout>
