<x-app-layout>
    <x-slot name="header">
        {{-- Adicionado 'gap-4' para criar espaço e evitar que colem --}}
        <div class="flex items-center justify-between gap-4">
            
            <h2 class="font-bold text-xl text-white leading-tight flex items-center gap-3">
                <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                {{ __('messages.navigation.admin_dashboard') }}
            </h2>

            {{-- Adicionado 'shrink-0' para o horário não amassar --}}
            <div class="shrink-0 text-xs text-slate-400 bg-slate-800/50 px-3 py-1 rounded-full border border-white/5">
                {{ __('messages.navigation.updated_at') }}: {{ now()->format('H:i') }}
            </div>
            
        </div>
    </x-slot>

    {{-- WRAPPER COM ALPINE PARA O LOADING --}}
    <div x-data="{ loaded: true }" class="py-8">
        
        {{-- 💀 SKELETON LOADER (Simula o Dashboard) --}}
        <div x-show="!loaded" x-cloak class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8 animate-pulse">
            
            {{-- Skeleton Alerta --}}
            <div class="h-24 w-full bg-white/5 rounded-2xl border border-white/5"></div>

            {{-- Skeleton Grid de Status --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                <div class="h-32 bg-white/5 rounded-2xl border border-white/5"></div>
                <div class="h-32 bg-white/5 rounded-2xl border border-white/5"></div>
                <div class="h-32 bg-white/5 rounded-2xl border border-white/5"></div>
                <div class="h-32 bg-white/5 rounded-2xl border border-white/5"></div>
            </div>

            {{-- 5. GRID: GRÁFICOS + LISTA --}}
            <div class="grid lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-8">
                    <div class="h-80 bg-white/5 rounded-3xl border border-white/5"></div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="h-64 bg-white/5 rounded-3xl border border-white/5"></div>
                        <div class="h-64 bg-white/5 rounded-3xl border border-white/5"></div>
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="h-8 w-1/2 bg-white/5 rounded"></div>
                    <div class="h-24 bg-white/5 rounded-2xl border border-white/5"></div>
                    <div class="h-24 bg-white/5 rounded-2xl border border-white/5"></div>
                    <div class="h-24 bg-white/5 rounded-2xl border border-white/5"></div>
                </div>
            </div>
        </div>

        {{-- ✅ CONTEÚDO REAL --}}
        <div x-show="loaded" style="display: none;" 
             class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8"
             x-transition:enter="transition ease-out duration-500"
             x-transition:enter-start="opacity-0 translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0">

            {{-- 1. 🚨 ALERTA DE PRIORIDADE (Efeito de Crise) --}}
            @if(isset($priorityStats['high']) && $priorityStats['high'] > 0)
                <div class="relative overflow-hidden rounded-2xl bg-red-500/10 border border-red-500/30 p-1 shadow-[0_0_30px_rgba(239,68,68,0.2)] animate-pulse-slow" role="alert" aria-labelledby="priority-alert-title">
                    <div class="absolute inset-0 bg-gradient-to-r from-red-600/10 to-transparent pointer-events-none"></div>
                    
                    <div class="relative flex flex-col md:flex-row items-center justify-between gap-6 p-6 bg-slate-950/40 backdrop-blur-sm rounded-xl">
                        <div class="flex items-center gap-5">
                            <div class="relative flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-red-500/20 text-3xl shadow-inner border border-red-500/20">
                                🔥
                                <span class="absolute top-0 right-0 -mr-1 -mt-1 flex h-4 w-4">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-4 w-4 bg-red-500"></span>
                                </span>
                            </div>
                            <div>
                                <h3 id="priority-alert-title" class="text-lg font-bold text-white tracking-wide">{{ __('messages.navigation.immediate_action') }}</h3>
                                <p class="text-red-200/80 text-sm mt-1">
                                    Existem <strong class="text-red-400 text-lg border-b border-red-500/50">{{ $priorityStats['high'] ?? 0 }}</strong> chamados marcados como <strong>Alta Prioridade</strong> na fila.
                                </p>
                            </div>
                        </div>
                        
                        <a href="{{ route('admin.tickets.index', ['priority' => 'high', 'open_only' => 1]) }}"
                           aria-label="{{ __('messages.navigation.resolve_now') }}: chamados de alta prioridade abertos" class="group whitespace-nowrap rounded-xl bg-red-600 px-6 py-2.5 font-bold text-white transition-all shadow-lg shadow-red-900/40 hover:bg-red-500 hover:shadow-red-600/40 hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-red-300/70 focus:ring-offset-2 focus:ring-offset-slate-950 flex items-center gap-2">
                            <span>{{ __('messages.navigation.resolve_now') }}</span>
                            <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                </div>
            @endif

            @if(isset($unassignedCount) && $unassignedCount > 0)
                <section class="rounded-2xl border border-amber-500/30 bg-amber-500/10 p-5" aria-labelledby="unassigned-tickets-title">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-4">
                            <div class="rounded-xl bg-amber-500/20 p-3 text-amber-400">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3Z" /></svg>
                            </div>
                            <div>
                                <h3 id="unassigned-tickets-title" class="font-bold text-white">{{ $unassignedCount }} {{ $unassignedCount === 1 ? __('messages.navigation.ticket_singular') : __('messages.navigation.ticket_plural') }} {{ __('messages.navigation.without_assignee') }}</h3>
                                <p class="mt-1 text-sm text-amber-200/80">{{ __('messages.navigation.assign_agent_hint') }}</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.tickets.index', ['assigned_to' => 'unassigned']) }}" class="inline-flex w-fit items-center justify-center rounded-lg bg-amber-600 px-6 py-2 text-sm font-bold text-white transition hover:bg-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-300/70 focus:ring-offset-2 focus:ring-offset-slate-950" aria-label="Ver chamados sem responsável">Ver chamados</a>
                    </div>
                </section>
            @endif

            @if(isset($agentStats) && count($agentStats) > 0)
                <section class="rounded-2xl border border-white/10 bg-slate-900/50 p-6" aria-labelledby="agent-ranking-title">
                    <div class="mb-6 flex items-center justify-between">
                        <h3 id="agent-ranking-title" class="flex items-center gap-2 text-lg font-bold text-white">
                            <svg class="h-5 w-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138Z" /></svg>
                            {{ __('messages.navigation.top_agents') }}
                        </h3>
                    </div>
                    <div class="space-y-3">
                        @foreach($agentStats as $index => $agent)
                            <article class="flex items-center gap-4 rounded-xl border border-white/5 bg-slate-800/50 p-3 transition hover:border-indigo-500/30">
                                <div class="flex h-8 w-8 items-center justify-center rounded-full {{ $index === 0 ? 'bg-yellow-500/20 text-yellow-400' : ($index === 1 ? 'bg-slate-400/20 text-slate-300' : 'bg-amber-700/20 text-amber-500') }} text-sm font-bold">{{ $index + 1 }}</div>
                                <div class="min-w-0 flex-1"><p class="truncate text-sm font-semibold text-white">{{ $agent->name }}</p><p class="text-xs text-slate-400">{{ $agent->resolved_count }} resolvidos de {{ $agent->assigned_tickets_count }} atribuídos @if($agent->avg_rating) • {{ number_format($agent->avg_rating, 1) }} @endif</p></div>
                                <div class="text-right"><p class="text-lg font-bold text-emerald-400">{{ $agent->resolved_count > 0 ? round(($agent->resolved_count / $agent->assigned_tickets_count) * 100) : 0 }}%</p><p class="text-[10px] uppercase text-slate-500">{{ __('messages.navigation.rate') }}</p></div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- 2. 📊 HUD DE ESTATÍSTICAS (Grid Pro) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                
                {{-- Card: NPS Score (NOVO) --}}
                <div class="relative overflow-hidden rounded-2xl bg-slate-900/60 border border-white/5 p-5 group hover:border-indigo-500/30 transition-all duration-300">
                    <div class="absolute right-0 top-0 w-24 h-24 bg-indigo-500/10 rounded-full blur-2xl group-hover:bg-indigo-500/20 transition"></div>
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <div class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ __('messages.navigation.nps_score') }}</div>
                            <div class="text-3xl font-black text-white mt-1 group-hover:scale-105 transition-transform origin-left">{{ $npsStats['score'] ?? 0 }}</div>
                        </div>
                        <div class="p-2 rounded-lg bg-indigo-500/10 text-indigo-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.175 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.382-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                        </div>
                    </div>
                    <div class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">
                        Média: {{ $npsStats['avg'] ?? 0 }} • {{ $npsStats['total'] ?? 0 }} respostas
                    </div>
                </div>

                {{-- Card: Inventário (NOVO) --}}
                <div class="relative overflow-hidden rounded-2xl bg-slate-900/60 border border-white/5 p-5 group hover:border-cyan-500/30 transition-all duration-300">
                    <div class="absolute right-0 top-0 w-24 h-24 bg-cyan-500/10 rounded-full blur-2xl group-hover:bg-cyan-500/20 transition"></div>
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <div class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ __('messages.navigation.equipment') }}</div>
                            <div class="text-3xl font-black text-white mt-1 group-hover:scale-105 transition-transform origin-left">{{ $assetStats->total_assets ?? 0 }}</div>
                        </div>
                        <div class="p-2 rounded-lg bg-cyan-500/10 text-cyan-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path></svg>
                        </div>
                    </div>
                    <div class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">
                        {{ $assetStats->active_assets ?? 0 }} Ativos • {{ $assetStats->maintenance_assets ?? 0 }} Manutenção
                    </div>
                </div>
                
                {{-- Card: Total --}}
                <div class="relative overflow-hidden rounded-2xl bg-slate-900/60 border border-white/5 p-5 group hover:border-slate-500/30 transition-all duration-300">
                    <div class="absolute right-0 top-0 w-24 h-24 bg-slate-500/10 rounded-full blur-2xl group-hover:bg-slate-500/20 transition"></div>
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <div class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ __('messages.navigation.total_tickets') }}</div>
                            <div class="text-3xl font-black text-white mt-1 group-hover:scale-105 transition-transform origin-left">{{ $stats->total ?? 0 }}</div>
                        </div>
                        <div class="p-2 rounded-lg bg-slate-500/10 text-slate-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        </div>
                    </div>
                    {{-- Barra de Progresso Decorativa --}}
                    <div class="w-full bg-slate-800 rounded-full h-1.5 overflow-hidden">
                        <div class="bg-slate-500 h-1.5 rounded-full" style="width: 100%"></div>
                    </div>
                </div>

                {{-- Card: Abertos --}}
                <div class="relative overflow-hidden rounded-2xl bg-slate-900/60 border border-white/5 p-5 group hover:border-emerald-500/30 transition-all duration-300">
                    <div class="absolute right-0 top-0 w-24 h-24 bg-emerald-500/10 rounded-full blur-2xl group-hover:bg-emerald-500/20 transition"></div>
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <div class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Em Aberto</div>
                            <div class="text-3xl font-black text-white mt-1 group-hover:scale-105 transition-transform origin-left">{{ $stats->open ?? 0 }}</div>
                        </div>
                        <div class="p-2 rounded-lg bg-emerald-500/10 text-emerald-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    @php 
                        $openPercent = ($stats->total > 0) ? ($stats->open / $stats->total) * 100 : 0;
                    @endphp
                    <div class="w-full bg-slate-800 rounded-full h-1.5 overflow-hidden">
                        <div class="bg-emerald-500 h-1.5 rounded-full" style="width: {{ $openPercent }}%"></div>
                    </div>
                </div>

                {{-- Card: Aguardando --}}
                <div class="relative overflow-hidden rounded-2xl bg-slate-900/60 border border-white/5 p-5 group hover:border-yellow-500/30 transition-all duration-300">
                    <div class="absolute right-0 top-0 w-24 h-24 bg-yellow-500/10 rounded-full blur-2xl group-hover:bg-yellow-500/20 transition"></div>
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <div class="text-xs font-bold text-yellow-400 uppercase tracking-widest">Aguardando</div>
                            <div class="text-3xl font-black text-white mt-1 group-hover:scale-105 transition-transform origin-left">{{ $stats->on_hold ?? 0 }}</div>
                        </div>
                        <div class="p-2 rounded-lg bg-yellow-500/10 text-yellow-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    @php 
                        $holdPercent = ($stats->total > 0) ? ($stats->on_hold / $stats->total) * 100 : 0;
                    @endphp
                    <div class="w-full bg-slate-800 rounded-full h-1.5 overflow-hidden">
                        <div class="bg-yellow-500 h-1.5 rounded-full" style="width: {{ $holdPercent }}%"></div>
                    </div>
                </div>

                {{-- Card: Resolvidos --}}
                <div class="relative overflow-hidden rounded-2xl bg-slate-900/60 border border-white/5 p-5 group hover:border-purple-500/30 transition-all duration-300">
                    <div class="absolute right-0 top-0 w-24 h-24 bg-purple-500/10 rounded-full blur-2xl group-hover:bg-purple-500/20 transition"></div>
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <div class="text-xs font-bold text-purple-400 uppercase tracking-widest">Resolvidos</div>
                            <div class="text-3xl font-black text-white mt-1 group-hover:scale-105 transition-transform origin-left">{{ $stats->resolved ?? 0 }}</div>
                        </div>
                        <div class="p-2 rounded-lg bg-purple-500/10 text-purple-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    @php 
                        $resPercent = ($stats->total > 0) ? ($stats->resolved / $stats->total) * 100 : 0;
                    @endphp
                    <div class="w-full bg-slate-800 rounded-full h-1.5 overflow-hidden">
                        <div class="bg-purple-500 h-1.5 rounded-full" style="width: {{ $resPercent }}%"></div>
                    </div>
                </div>
            </div>

            {{-- 3. ÁREA PRINCIPAL (Gráficos e Lista) --}}
            <div class="grid lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-2 space-y-8">
                    {{-- GRÁFICO PRINCIPAL: VOLUME SEMANAL --}}
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center justify-between px-1">
                            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
                                Volume Semanal
                            </h3>
                        </div>
                        
                        <div class="relative w-full p-4 sm:p-6 rounded-3xl bg-slate-900/80 border border-white/10 shadow-xl">
                            <div class="h-80 w-full relative z-10">
                                <canvas id="weeklyChart" role="img" aria-label="Volume de chamados nos últimos sete dias"></canvas>
                            </div>
                        </div>
                    </div>

                    {{-- GRID DE GRÁFICOS SECUNDÁRIOS --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- VOLUME POR CATEGORIA --}}
                        <div class="flex flex-col gap-4">
                            <h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest px-1">Volume por Categoria</h3>
                            <div class="p-6 rounded-3xl bg-slate-900/80 border border-white/10 shadow-xl h-64">
                                <canvas id="categoryChart" role="img" aria-label="Distribuição de chamados por categoria"></canvas>
                            </div>
                        </div>

                        {{-- MÉTRICA DE SLA --}}
                        <div class="flex flex-col gap-4">
                            <h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest px-1">Performance de SLA</h3>
                            <div class="p-6 rounded-3xl bg-slate-900/80 border border-white/10 shadow-xl h-64 flex flex-col items-center justify-center text-center">
                                <div class="relative mb-4">
                                    <svg class="w-32 h-32 transform -rotate-90">
                                        <circle cx="64" cy="64" r="58" stroke="currentColor" stroke-width="8" fill="transparent" class="text-slate-800" />
                                        <circle cx="64" cy="64" r="58" stroke="currentColor" stroke-width="8" fill="transparent" 
                                                class="text-indigo-500" 
                                                stroke-dasharray="{{ 2 * pi() * 58 }}" 
                                                stroke-dashoffset="{{ (2 * pi() * 58) * (1 - (($slaStats['within_sla_percent'] ?? 0) / 100)) }}" 
                                                stroke-linecap="round" />
                                    </svg>
                                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                                        <span class="text-2xl font-black text-white">{{ $slaStats['within_sla_percent'] ?? 0 }}%</span>
                                        <span class="text-[10px] text-slate-500 uppercase font-bold">No Prazo</span>
                                    </div>
                                </div>
                                <div class="text-xs text-slate-400">
                                    Tempo Médio de Resolução: <strong class="text-white">{{ $avgResolution }}h</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- LISTA RECENTE (Feed de Atividade) --}}
                <div class="flex flex-col gap-4">
                    <div class="flex items-center justify-between px-1">
                        <h3 class="text-lg font-bold text-white flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Últimos Chamados
                        </h3>
                        <a href="{{ route('admin.tickets.index') }}" class="text-xs font-medium text-slate-400 transition hover:text-white focus:outline-none focus:ring-2 focus:ring-indigo-400/70 focus:ring-offset-2 focus:ring-offset-slate-950">Ver todos &rarr;</a>
                    </div>

                    <div class="space-y-3">
                        @if(isset($latestTickets) && count($latestTickets) > 0)
                            @foreach($latestTickets as $ticket)
                                <a href="{{ route('admin.tickets.show', $ticket) }}" 
                                   class="group block rounded-2xl bg-slate-900/60 p-4 border border-white/5 transition-all duration-300 hover:bg-slate-800 hover:border-indigo-500/30 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-indigo-400/70 focus:ring-offset-2 focus:ring-offset-slate-950" aria-label="Abrir chamado #{{ $ticket->id }}: {{ $ticket->subject }}">
                                    
                                    <div class="flex justify-between items-start gap-3 mb-2">
                                        <div class="flex items-center gap-2">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-950 text-slate-500 border border-white/5">
                                                #{{ $ticket->id }}
                                            </span>
                                            <span class="text-[10px] text-slate-400 uppercase tracking-wide">
                                                {{ $ticket->category ?? 'Geral' }}
                                            </span>
                                        </div>
                                        <x-ticket-status :status="$ticket->status" />
                                    </div>

                                    <h4 class="text-sm font-bold text-slate-200 group-hover:text-white truncate transition-colors mb-2">
                                        {{ $ticket->subject }}
                                    </h4>

                                    <div class="flex items-center gap-2 pt-2 border-t border-white/5">
                                        <div class="h-5 w-5 rounded-full bg-slate-700 flex items-center justify-center text-[10px] text-slate-300 font-bold">
                                            {{ substr($ticket->user->name ?? 'U', 0, 1) }}
                                        </div>
                                        <span class="text-xs text-slate-400 truncate max-w-[120px]">{{ $ticket->user->name ?? 'Usuário' }}</span>
                                        <span class="text-[10px] text-slate-600 ml-auto">{{ $ticket->created_at->diffForHumans() }}</span>
                                    </div>
                                </a>
                            @endforeach
                        @else
                            <div class="flex flex-col items-center justify-center py-12 px-4 rounded-2xl border border-dashed border-white/10 bg-slate-900/30 text-center">
                                <div class="text-3xl mb-2 opacity-50">📭</div>
                                <div class="text-slate-500 text-sm">Sem chamados recentes.</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Script do Gráfico --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Gráfico de Volume Semanal
            const ctxWeekly = document.getElementById('weeklyChart');
            if (ctxWeekly) {
                new Chart(ctxWeekly, {
                    type: 'line',
                    data: {
                        labels: @json($chartLabels ?? []),
                        datasets: [{
                            label: 'Chamados',
                            data: @json($chartValues ?? []),
                            borderColor: '#6366f1',
                            backgroundColor: 'rgba(99, 102, 241, 0.1)',
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#6366f1',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { 
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: 'rgba(15, 23, 42, 0.9)',
                                padding: 12,
                                cornerRadius: 12,
                                displayColors: false
                            }
                        },
                        scales: {
                            y: { beginAtZero: true, grid: { color: 'rgba(255, 255, 255, 0.05)' }, ticks: { color: '#64748b' } },
                            x: { grid: { display: false }, ticks: { color: '#64748b' } }
                        }
                    }
                });
            }

            // 2. Gráfico de Volume por Categoria
            const ctxCategory = document.getElementById('categoryChart');
            if (ctxCategory) {
                new Chart(ctxCategory, {
                    type: 'doughnut',
                    data: {
                        labels: @json($categoryLabels ?? []),
                        datasets: [{
                            data: @json($categoryValues ?? []),
                            backgroundColor: ['#6366f1', '#06b6d4', '#10b981', '#f59e0b', '#ef4444'],
                            borderWidth: 0,
                            hoverOffset: 10
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '70%',
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: { color: '#94a3b8', font: { size: 10 }, usePointStyle: true, padding: 15 }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>
