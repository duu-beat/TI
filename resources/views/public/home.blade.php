@extends('layouts.site')

@section('title', __('messages.seo.home_title'))
@section('meta_description', __('messages.seo.home_description'))

@section('content')
<div class="relative isolate overflow-hidden">
    <div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden" aria-hidden="true">
        <div class="absolute -left-40 top-0 h-[34rem] w-[34rem] rounded-full bg-indigo-600/10 blur-3xl"></div>
        <div class="absolute -right-40 top-32 h-[30rem] w-[30rem] rounded-full bg-cyan-500/10 blur-3xl"></div>
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-cyan-400/30 to-transparent"></div>
    </div>

    <section class="relative" aria-labelledby="home-hero-title">
        <div class="mx-auto max-w-7xl px-6 pb-20 pt-16 sm:pb-28 sm:pt-24 lg:px-8 lg:pb-32 lg:pt-28">
            <div class="grid items-center gap-14 lg:grid-cols-[0.94fr_1.06fr] lg:gap-16">
                <div class="max-w-2xl">
                    <p class="inline-flex items-center gap-2 rounded-full border border-indigo-400/20 bg-indigo-500/10 px-4 py-2 text-[11px] font-bold uppercase tracking-[0.18em] text-indigo-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-cyan-300 shadow-[0_0_10px_rgba(103,232,249,0.9)]"></span>
                        {{ __('messages.public.home_badge') }}
                    </p>
                    <h1 id="home-hero-title" class="mt-7 text-4xl font-black tracking-tight text-white sm:text-5xl lg:text-7xl lg:leading-[1.02]">
                        {{ __('messages.public.home_title') }}
                        <span class="mt-2 block bg-gradient-to-r from-indigo-300 via-cyan-300 to-emerald-300 bg-clip-text text-transparent">{{ __('messages.public.home_title_highlight') }}</span>
                    </h1>
                    <p class="mt-7 max-w-xl text-base leading-8 text-slate-300 sm:text-lg">{{ __('messages.public.home_description') }}</p>
                    <div class="mt-10 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-indigo-500 to-cyan-400 px-7 py-4 text-sm font-bold text-slate-950 transition hover:-translate-y-0.5 hover:brightness-110 hover:shadow-[0_0_28px_rgba(34,211,238,0.25)] focus:outline-none focus:ring-2 focus:ring-cyan-200 focus:ring-offset-2 focus:ring-offset-slate-950">
                            {{ __('messages.public.create_account') }}
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7" /></svg>
                        </a>
                        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-2 rounded-2xl border border-white/10 bg-white/[0.04] px-7 py-4 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:border-white/20 hover:bg-white/[0.08] focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:ring-offset-2 focus:ring-offset-slate-950">
                            {{ __('messages.public.talk_to_specialist') }}
                            <span class="text-cyan-300" aria-hidden="true">→</span>
                        </a>
                    </div>
                    <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3 text-xs font-semibold text-slate-500">
                        <span class="inline-flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-emerald-400 shadow-[0_0_10px_rgba(52,211,153,0.8)]"></span>Operação organizada</span>
                        <span class="inline-flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-cyan-400"></span>Histórico rastreável</span>
                        <span class="inline-flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-indigo-400"></span>Mais clareza para decidir</span>
                    </div>
                </div>

                <div class="relative mx-auto w-full max-w-xl lg:max-w-none" aria-label="Prévia da operação de suporte">
                    <div class="absolute -inset-5 rounded-[2.5rem] bg-gradient-to-br from-indigo-500/15 via-transparent to-cyan-400/10 blur-2xl" aria-hidden="true"></div>
                    <div class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/85 p-4 shadow-2xl shadow-slate-950/50 backdrop-blur-xl sm:p-5">
                        <div class="flex items-center justify-between border-b border-white/10 px-2 pb-4">
                            <div class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-red-400/80"></span><span class="h-2.5 w-2.5 rounded-full bg-amber-400/80"></span><span class="h-2.5 w-2.5 rounded-full bg-emerald-400/80"></span></div>
                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">Suporte TI / Visão geral</span>
                        </div>
                        <div class="grid gap-3 py-5 sm:grid-cols-3">
                            <div class="rounded-2xl border border-indigo-400/15 bg-indigo-500/10 p-4"><p class="text-[10px] font-bold uppercase tracking-wider text-indigo-200">Chamados abertos</p><p class="mt-2 text-2xl font-black text-white">24</p><p class="mt-1 text-xs text-indigo-200/70">+12% esta semana</p></div>
                            <div class="rounded-2xl border border-cyan-400/15 bg-cyan-500/10 p-4"><p class="text-[10px] font-bold uppercase tracking-wider text-cyan-200">Dentro do SLA</p><p class="mt-2 text-2xl font-black text-white">96%</p><p class="mt-1 text-xs text-cyan-200/70">Acompanhamento ativo</p></div>
                            <div class="rounded-2xl border border-emerald-400/15 bg-emerald-500/10 p-4"><p class="text-[10px] font-bold uppercase tracking-wider text-emerald-200">Ativos rastreados</p><p class="mt-2 text-2xl font-black text-white">318</p><p class="mt-1 text-xs text-emerald-200/70">Inventário atualizado</p></div>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-slate-950/55 p-4">
                            <div class="flex items-center justify-between"><div><p class="text-sm font-bold text-white">Atividade operacional</p><p class="mt-1 text-xs text-slate-500">Últimas atualizações do atendimento</p></div><span class="rounded-full bg-emerald-400/10 px-2.5 py-1 text-[10px] font-bold text-emerald-300">Ao vivo</span></div>
                            <div class="mt-5 space-y-4">
                                <div class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-cyan-400"></span><div class="min-w-0 flex-1"><div class="flex justify-between gap-3"><p class="truncate text-xs font-semibold text-slate-200">Chamado atualizado pelo suporte</p><span class="text-[10px] text-slate-600">agora</span></div><div class="mt-2 h-1.5 overflow-hidden rounded-full bg-white/5"><div class="h-full w-4/5 rounded-full bg-gradient-to-r from-indigo-400 to-cyan-400"></div></div></div></div>
                                <div class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-emerald-400"></span><div class="min-w-0 flex-1"><div class="flex justify-between gap-3"><p class="truncate text-xs font-semibold text-slate-200">Termo digital assinado</p><span class="text-[10px] text-slate-600">12 min</span></div><p class="mt-1 text-[11px] text-slate-500">Notebook • Departamento financeiro</p></div></div>
                                <div class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-amber-400"></span><div class="min-w-0 flex-1"><div class="flex justify-between gap-3"><p class="truncate text-xs font-semibold text-slate-200">SLA em acompanhamento</p><span class="text-[10px] text-slate-600">28 min</span></div><p class="mt-1 text-[11px] text-slate-500">Prioridade alta • Rede</p></div></div>
                            </div>
                        </div>
                        <div class="mt-3 flex items-center justify-between rounded-2xl border border-white/10 bg-white/[0.03] px-4 py-3"><span class="text-xs text-slate-400">Ambiente protegido e auditável</span><span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-300"><span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>Estável</span></div>
                    </div>
                </div>
            </div>

            <div class="mt-14 grid gap-4 sm:grid-cols-3 lg:col-span-2 lg:mt-2">
                <article class="rounded-2xl border border-white/10 bg-slate-900/55 p-5 text-left shadow-xl shadow-slate-950/15 backdrop-blur-sm transition hover:-translate-y-1 hover:border-indigo-400/30">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-indigo-400/20 bg-indigo-500/10 text-indigo-200"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg></div>
                    <h2 class="mt-4 text-sm font-bold text-white">{{ __('messages.public.context_support') }}</h2><p class="mt-2 text-sm leading-6 text-slate-400">{{ __('messages.public.context_support_text') }}</p>
                </article>
                <article class="rounded-2xl border border-white/10 bg-slate-900/55 p-5 text-left shadow-xl shadow-slate-950/15 backdrop-blur-sm transition hover:-translate-y-1 hover:border-cyan-400/30">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-cyan-400/20 bg-cyan-500/10 text-cyan-200"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v6h12Z" /></svg></div>
                    <h2 class="mt-4 text-sm font-bold text-white">{{ __('messages.public.security_governance') }}</h2><p class="mt-2 text-sm leading-6 text-slate-400">{{ __('messages.public.security_governance_text') }}</p>
                </article>
                <article class="rounded-2xl border border-white/10 bg-slate-900/55 p-5 text-left shadow-xl shadow-slate-950/15 backdrop-blur-sm transition hover:-translate-y-1 hover:border-emerald-400/30">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-emerald-400/20 bg-emerald-500/10 text-emerald-200"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M7 4v6m10-6v6M6 12h12v7H6z" /></svg></div>
                    <h2 class="mt-4 text-sm font-bold text-white">{{ __('messages.public.trackable_assets') }}</h2><p class="mt-2 text-sm leading-6 text-slate-400">{{ __('messages.public.trackable_assets_text') }}</p>
                </article>
            </div>
        </div>
    </section>

    <section class="border-y border-white/5 bg-slate-900/35 py-20 sm:py-24" aria-labelledby="services-title">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-5 md:flex-row md:items-end"><div class="max-w-2xl"><p class="text-[11px] font-bold uppercase tracking-[0.2em] text-cyan-300">{{ __('messages.public.clearer_operation') }}</p><h2 id="services-title" class="mt-3 text-3xl font-black tracking-tight text-white sm:text-4xl">{{ __('messages.public.services_title') }}</h2><p class="mt-5 text-base leading-7 text-slate-400">{{ __('messages.public.services_description') }}</p></div><a href="{{ route('services') }}" class="inline-flex shrink-0 items-center gap-2 text-sm font-bold text-cyan-300 transition hover:text-cyan-100 focus:outline-none focus:ring-2 focus:ring-cyan-300 focus:ring-offset-4 focus:ring-offset-slate-950">{{ __('messages.public.learn_services') }} <span aria-hidden="true">→</span></a></div>
            <div class="mt-12 grid gap-5 md:grid-cols-2">
                <article class="group rounded-3xl border border-white/10 bg-slate-950/45 p-6 transition hover:border-indigo-400/30 hover:bg-slate-900/65 sm:p-7"><div class="flex items-start gap-4"><span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-indigo-500/10 text-indigo-200"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17v-2a4 4 0 0 1 4-4h5m0 0-3-3m3 3-3 3M5 19V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v2" /></svg></span><div><h3 class="text-lg font-bold text-white">Chamados que evoluem com o atendimento</h3><p class="mt-2 text-sm leading-6 text-slate-400">Abertura guiada, anexos, histórico em linha do tempo, respostas internas e comunicação clara com quem solicitou.</p></div></div></article>
                <article class="group rounded-3xl border border-white/10 bg-slate-950/45 p-6 transition hover:border-cyan-400/30 hover:bg-slate-900/65 sm:p-7"><div class="flex items-start gap-4"><span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-cyan-500/10 text-cyan-200"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg></span><div><h3 class="text-lg font-bold text-white">SLA que deixa os riscos visíveis</h3><p class="mt-2 text-sm leading-6 text-slate-400">Contagem regressiva, alertas preventivos, escalonamento e relatórios para que prazos não virem surpresas.</p></div></div></article>
                <article class="group rounded-3xl border border-white/10 bg-slate-950/45 p-6 transition hover:border-emerald-400/30 hover:bg-slate-900/65 sm:p-7"><div class="flex items-start gap-4"><span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-500/10 text-emerald-200"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 13h2l2-6 4 12 3-8 2 2h5" /></svg></span><div><h3 class="text-lg font-bold text-white">Inventário com responsabilidade</h3><p class="mt-2 text-sm leading-6 text-slate-400">Ativos identificados por QR Code, histórico de movimentação e termos digitais assinados no celular ou tablet.</p></div></div></article>
                <article class="group rounded-3xl border border-white/10 bg-slate-950/45 p-6 transition hover:border-violet-400/30 hover:bg-slate-900/65 sm:p-7"><div class="flex items-start gap-4"><span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-violet-500/10 text-violet-200"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.25a8.5 8.5 0 0 0-7.42 4.35.8.8 0 0 0 0 .8A8.5 8.5 0 0 0 12 15.75a8.5 8.5 0 0 0 7.42-4.35.8.8 0 0 0 0-.8A8.5 8.5 0 0 0 12 6.25ZM12 13a2 2 0 1 1 0-4 2 2 0 0 1 0 4Z" /></svg></span><div><h3 class="text-lg font-bold text-white">Conhecimento que reduz demanda repetitiva</h3><p class="mt-2 text-sm leading-6 text-slate-400">Artigos publicados, busca por categoria e sugestões contextuais antes mesmo da abertura de um chamado.</p></div></div></article>
            </div>
        </div>
    </section>

    <section class="py-20 sm:py-24" aria-labelledby="flow-title">
        <div class="mx-auto max-w-7xl px-6 lg:px-8"><div class="grid gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:items-center"><div><p class="text-[11px] font-bold uppercase tracking-[0.2em] text-emerald-300">{{ __('messages.public.flow_label') }}</p><h2 id="flow-title" class="mt-3 text-3xl font-black tracking-tight text-white sm:text-4xl">{{ __('messages.public.flow_title') }}</h2><p class="mt-5 max-w-xl text-base leading-7 text-slate-400">{{ __('messages.public.flow_description') }}</p><a href="{{ route('services') }}" class="mt-8 inline-flex items-center gap-2 text-sm font-bold text-cyan-300 transition hover:text-cyan-100 focus:outline-none focus:ring-2 focus:ring-cyan-300 focus:ring-offset-4 focus:ring-offset-slate-950">{{ __('messages.public.learn_services') }} <span aria-hidden="true">→</span></a></div><ol class="space-y-4" aria-label="Etapas de atendimento"><li class="flex gap-4 rounded-2xl border border-white/10 bg-slate-900/55 p-5"><span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-indigo-500/15 text-sm font-black text-indigo-200">01</span><div><h3 class="font-bold text-white">Solicite com clareza</h3><p class="mt-1 text-sm leading-6 text-slate-400">Abra um chamado, detalhe o contexto e anexe fotos, PDFs ou outros arquivos necessários.</p></div></li><li class="flex gap-4 rounded-2xl border border-white/10 bg-slate-900/55 p-5"><span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-cyan-500/15 text-sm font-black text-cyan-200">02</span><div><h3 class="font-bold text-white">Acompanhe com transparência</h3><p class="mt-1 text-sm leading-6 text-slate-400">Status, prazo de SLA, mensagens e decisões técnicas ficam registrados no mesmo lugar.</p></div></li><li class="flex gap-4 rounded-2xl border border-white/10 bg-slate-900/55 p-5"><span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-500/15 text-sm font-black text-emerald-200">03</span><div><h3 class="font-bold text-white">Melhore com governança</h3><p class="mt-1 text-sm leading-6 text-slate-400">Relatórios, auditoria, indicadores e Base de Conhecimento ajudam a reduzir recorrências.</p></div></li></ol></div></div>
    </section>

    <section class="border-y border-white/5 bg-gradient-to-r from-indigo-500/[0.08] via-slate-900/65 to-cyan-500/[0.07] py-20 sm:py-24" aria-labelledby="governance-title">
        <div class="mx-auto grid max-w-7xl gap-10 px-6 lg:grid-cols-[1.15fr_0.85fr] lg:items-center lg:px-8"><div><p class="text-[11px] font-bold uppercase tracking-[0.2em] text-violet-200">{{ __('messages.public.governance_label') }}</p><h2 id="governance-title" class="mt-3 text-3xl font-black tracking-tight text-white sm:text-4xl">{{ __('messages.public.governance_title') }}</h2><p class="mt-5 max-w-2xl text-base leading-7 text-slate-300">O mesmo ambiente que organiza o atendimento também ajuda a proteger identidades, registrar mudanças, acompanhar incidentes críticos e dar visibilidade para decisões de governança.</p></div><div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1"><div class="rounded-2xl border border-violet-400/15 bg-slate-950/40 p-4"><p class="text-sm font-bold text-white">Acessos protegidos</p><p class="mt-1 text-sm leading-6 text-slate-400">Autenticação em dois fatores para o núcleo de segurança e perfis privilegiados monitorados.</p></div><div class="rounded-2xl border border-amber-400/15 bg-slate-950/40 p-4"><p class="text-sm font-bold text-white">Decisões auditáveis</p><p class="mt-1 text-sm leading-6 text-slate-400">Eventos relevantes e resoluções críticas deixam rastreabilidade para a gestão.</p></div><div class="rounded-2xl border border-emerald-400/15 bg-slate-950/40 p-4"><p class="text-sm font-bold text-white">Ativos com termo digital</p><p class="mt-1 text-sm leading-6 text-slate-400">Entregas e devoluções registradas com assinatura e PDF armazenado de forma privada.</p></div></div></div>
    </section>

    <section class="py-20 sm:py-28" aria-labelledby="home-cta-title"><div class="mx-auto max-w-4xl px-6 text-center lg:px-8"><p class="text-[11px] font-bold uppercase tracking-[0.2em] text-cyan-300">{{ __('messages.public.next_step') }}</p><h2 id="home-cta-title" class="mt-3 text-3xl font-black tracking-tight text-white sm:text-5xl">{{ __('messages.public.cta_title') }}</h2><p class="mx-auto mt-5 max-w-2xl text-base leading-7 text-slate-400">{{ __('messages.public.cta_description') }}</p><div class="mt-9 flex flex-col justify-center gap-3 sm:flex-row"><a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-white px-7 py-4 text-sm font-bold text-slate-950 transition hover:bg-cyan-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-slate-950">Falar com especialista <span aria-hidden="true">→</span></a><a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-2xl border border-white/15 bg-white/[0.04] px-7 py-4 text-sm font-bold text-white transition hover:bg-white/[0.09] focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:ring-offset-2 focus:ring-offset-slate-950">Criar conta</a></div></div></section>
</div>
@endsection
