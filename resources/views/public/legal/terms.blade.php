@extends('layouts.site')

@section('title', __('messages.seo.terms_title'))
@section('meta_description', __('messages.seo.terms_description'))

@section('content')
@php($termsUpdatedAt = '28/11/2026')
<div class="relative isolate min-h-screen overflow-hidden print:bg-white print:text-black" x-data="{ loaded: false }" x-init="requestAnimationFrame(() => loaded = true)">
    <div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden print:hidden" aria-hidden="true">
        <div class="absolute -right-40 top-0 h-[32rem] w-[32rem] rounded-full bg-indigo-500/10 blur-3xl"></div>
        <div class="absolute -left-40 top-[32rem] h-[28rem] w-[28rem] rounded-full bg-cyan-500/10 blur-3xl"></div>
    </div>

    <div x-show="!loaded" x-cloak class="mx-auto max-w-7xl px-6 py-20 lg:px-8" aria-label="Carregando termos de uso" role="status">
        <div class="animate-pulse grid gap-10 lg:grid-cols-[0.35fr_1fr]">
            <div class="h-52 rounded-3xl bg-white/5"></div>
            <div class="space-y-6"><div class="h-12 w-2/3 rounded-2xl bg-white/5"></div>@for($i = 0; $i < 5; $i++)<div class="space-y-3"><div class="h-5 w-1/3 rounded bg-white/5"></div><div class="h-4 w-full rounded bg-white/5"></div><div class="h-4 w-4/5 rounded bg-white/5"></div></div>@endfor</div>
        </div>
    </div>

    <div x-show="loaded" x-cloak x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0" class="relative z-10 mx-auto max-w-7xl px-6 py-16 lg:px-8 lg:py-24">
        <div class="grid gap-10 lg:grid-cols-[0.34fr_1fr] lg:gap-16">
            <aside class="lg:sticky lg:top-28 lg:self-start print:hidden">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-400 transition hover:text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 19-7-7 7-7" /></svg>
                    {{ __('messages.public.back_home') }}
                </a>
                <p class="mt-9 text-[11px] font-bold uppercase tracking-[0.2em] text-indigo-300">{{ __('messages.public.legal_section') }}</p>
                <nav class="mt-4 space-y-2" aria-label="Navegação jurídica">
                    <a href="{{ route('terms') }}" aria-current="page" class="flex items-center gap-3 rounded-2xl border border-indigo-400/20 bg-indigo-500/10 px-4 py-3 text-sm font-semibold text-indigo-200">
                        <svg class="h-5 w-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.6a1 1 0 0 1 .7.3l5.4 5.4a1 1 0 0 1 .3.7V19a2 2 0 0 1-2 2Z" /></svg>
                        {{ __('messages.public.terms_title') }}
                    </a>
                    <a href="{{ route('privacy') }}" class="flex items-center gap-3 rounded-2xl border border-transparent px-4 py-3 text-sm font-semibold text-slate-400 transition hover:border-white/10 hover:bg-white/[0.04] hover:text-white">
                        <svg class="h-5 w-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2Zm10-10V7a4 4 0 0 0-8 0v4" /></svg>
                        {{ __('messages.public.privacy_title') }}
                    </a>
                    <a href="{{ route('sla') }}" class="flex items-center gap-3 rounded-2xl border border-transparent px-4 py-3 text-sm font-semibold text-slate-400 transition hover:border-white/10 hover:bg-white/[0.04] hover:text-white">
                        <svg class="h-5 w-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        SLA (Níveis de Serviço)
                    </a>
                </nav>
                <div class="mt-7 rounded-3xl border border-indigo-400/15 bg-gradient-to-br from-indigo-500/[0.08] to-cyan-500/[0.08] p-5">
                    <p class="text-xs leading-5 text-slate-400">Ficou com alguma dúvida sobre estes termos?</p>
                    <a href="{{ route('contact') }}" class="mt-3 inline-flex items-center gap-2 text-sm font-bold text-indigo-300 transition hover:text-indigo-100">Falar com a equipe <span aria-hidden="true">→</span></a>
                </div>
            </aside>

            <main id="terms-content" class="min-w-0" aria-labelledby="terms-title">
                <header class="border-b border-white/10 pb-8 print:border-black/10">
                    <div class="flex flex-wrap items-center gap-3"><span class="inline-flex items-center gap-2 rounded-full border border-indigo-400/20 bg-indigo-500/10 px-3 py-1.5 text-[10px] font-black uppercase tracking-[0.18em] text-indigo-200"><span class="h-1.5 w-1.5 rounded-full bg-indigo-300"></span>Documento jurídico</span><span class="text-xs text-slate-500 print:text-gray-600">Atualizado em {{ $termsUpdatedAt }}</span></div>
                    <h1 id="terms-title" class="mt-5 text-4xl font-black tracking-tight text-white sm:text-5xl print:text-black">{{ __('messages.public.terms_title') }}</h1>
                    <p class="mt-4 max-w-2xl text-base leading-7 text-slate-400 print:text-gray-600">{{ __('messages.public.terms_description') }}</p>
                </header>

                <div class="mt-8 space-y-5 text-[15px] leading-8 text-slate-300 print:text-black">
                    <section class="rounded-3xl border border-white/10 bg-slate-900/55 p-6 sm:p-8 print:border-gray-300 print:bg-transparent" aria-labelledby="terms-acceptance"><div class="flex items-start gap-4"><span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-indigo-500/10 text-xs font-black text-indigo-300">01</span><div><h2 id="terms-acceptance" class="text-xl font-black text-white print:text-black">1. Aceitação</h2><p class="mt-4 print:text-gray-800">Ao acessar a plataforma <strong>Suporte TI</strong>, você concorda integralmente com estes termos. Se não concordar com alguma parte, não deverá utilizar nossos serviços.</p></div></div></section>
                    <section class="rounded-3xl border border-white/10 bg-slate-900/55 p-6 sm:p-8 print:border-gray-300 print:bg-transparent" aria-labelledby="terms-license"><div class="flex items-start gap-4"><span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-cyan-500/10 text-xs font-black text-cyan-300">02</span><div><h2 id="terms-license" class="text-xl font-black text-white print:text-black">2. Uso da Licença</h2><p class="mt-4 print:text-gray-800">É concedida permissão temporária para acessar o painel de suporte. Sob esta licença, você não pode:</p><ul class="mt-4 space-y-2 pl-5 text-sm text-slate-400 marker:text-cyan-400 print:text-gray-800"><li>Tentar descompilar ou fazer engenharia reversa de qualquer software contido no site;</li><li>Remover quaisquer direitos autorais ou outras notações de propriedade;</li><li>Transferir suas credenciais de acesso para outra pessoa ("compartilhamento de conta").</li></ul></div></div></section>
                    <section class="rounded-3xl border border-white/10 bg-slate-900/55 p-6 sm:p-8 print:border-gray-300 print:bg-transparent" aria-labelledby="terms-suspension"><div class="flex items-start gap-4"><span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-500/10 text-xs font-black text-amber-300">03</span><div><h2 id="terms-suspension" class="text-xl font-black text-white print:text-black">3. Cancelamento e Suspensão</h2><p class="mt-4 print:text-gray-800">Podemos encerrar ou suspender seu acesso imediatamente, sem aviso prévio ou responsabilidade, por qualquer motivo, inclusive se você violar estes Termos. Após a rescisão, seu direito de usar o Serviço cessará imediatamente.</p></div></div></section>
                    <section class="rounded-3xl border border-white/10 bg-slate-900/55 p-6 sm:p-8 print:border-gray-300 print:bg-transparent" aria-labelledby="terms-liability"><div class="flex items-start gap-4"><span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-rose-500/10 text-xs font-black text-rose-300">04</span><div><h2 id="terms-liability" class="text-xl font-black text-white print:text-black">4. Limitação de Responsabilidade</h2><p class="mt-4 print:text-gray-800">Em nenhum caso o Suporte TI será responsável por danos indiretos, incidentais ou consequentes decorrentes do uso ou incapacidade de usar o serviço.</p></div></div></section>
                    <section class="rounded-3xl border border-indigo-400/20 bg-indigo-500/[0.06] p-6 sm:p-8 print:border-gray-300 print:bg-gray-50" aria-labelledby="terms-law"><div class="flex items-start gap-4"><span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-indigo-500/10 text-xs font-black text-indigo-300">05</span><div><h2 id="terms-law" class="text-xl font-black text-white print:text-black">5. Foro e Legislação</h2><p class="mt-4 print:text-gray-800">Estes termos são regidos e interpretados de acordo com as leis do <strong>Brasil</strong>. Você se submete irrevogavelmente à jurisdição exclusiva dos tribunais do estado do Rio de Janeiro.</p></div></div></section>
                </div>
            </main>
        </div>
    </div>
</div>
@endsection
