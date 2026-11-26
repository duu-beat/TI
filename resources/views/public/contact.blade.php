@extends('layouts.site')

@section('title', __('messages.seo.contact_title'))
@section('meta_description', __('messages.seo.contact_description'))

@section('content')
<div class="relative isolate overflow-hidden py-16 sm:py-20 lg:py-28">
    <div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden" aria-hidden="true">
        <div class="absolute -right-32 -top-32 h-96 w-96 rounded-full bg-indigo-600/15 blur-3xl"></div>
        <div class="absolute -bottom-48 -left-32 h-[28rem] w-[28rem] rounded-full bg-cyan-500/10 blur-3xl"></div>
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-cyan-400/30 to-transparent"></div>
    </div>

    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="grid items-start gap-12 lg:grid-cols-[0.82fr_1.18fr] lg:gap-20">
            <section class="lg:sticky lg:top-28" aria-labelledby="contact-title">
                <div class="mb-8 inline-flex items-center gap-2 rounded-full border border-cyan-400/20 bg-cyan-400/10 px-3 py-1.5 text-xs font-bold uppercase tracking-[0.18em] text-cyan-300">
                    <span class="h-1.5 w-1.5 rounded-full bg-cyan-300 shadow-[0_0_12px_rgba(103,232,249,0.9)]"></span>
                    {{ __('messages.public.contact_team') }}
                </div>

                <h1 id="contact-title" class="max-w-xl text-4xl font-black tracking-tight text-white sm:text-5xl lg:text-6xl">
                    {{ __('messages.public.contact_title') }}
                    <span class="block bg-gradient-to-r from-indigo-300 via-cyan-300 to-cyan-400 bg-clip-text text-transparent">
                        {{ __('messages.public.contact_title_highlight') }}
                    </span>
                </h1>

                <p class="mt-6 max-w-xl text-base leading-8 text-slate-400 sm:text-lg">
                    {{ __('messages.public.contact_description') }}
                </p>

                <div class="mt-10 grid gap-3 sm:grid-cols-3 lg:grid-cols-1">
                    <a href="mailto:contato@suporteti.com" class="group flex items-center gap-4 rounded-2xl border border-white/10 bg-white/[0.04] p-4 transition hover:-translate-y-0.5 hover:border-indigo-400/40 hover:bg-indigo-400/[0.08] focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:ring-offset-2 focus:ring-offset-slate-950">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-500/15 text-indigo-300 ring-1 ring-inset ring-indigo-400/20">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8.25 12 14l9-5.75M4.5 19.5h15A1.5 1.5 0 0 0 21 18V6a1.5 1.5 0 0 0-1.5-1.5h-15A1.5 1.5 0 0 0 3 6v12a1.5 1.5 0 0 0 1.5 1.5Z" /></svg>
                        </span>
                        <span class="min-w-0"><span class="block text-[11px] font-bold uppercase tracking-widest text-slate-500">{{ __('messages.public.email_label') }}</span><span class="mt-1 block truncate text-sm font-semibold text-white group-hover:text-cyan-200">contato@suporteti.com</span></span>
                    </a>

                    <a href="https://wa.me/5521999999999" target="_blank" rel="noopener noreferrer" class="group flex items-center gap-4 rounded-2xl border border-white/10 bg-white/[0.04] p-4 transition hover:-translate-y-0.5 hover:border-emerald-400/40 hover:bg-emerald-400/[0.08] focus:outline-none focus:ring-2 focus:ring-emerald-300 focus:ring-offset-2 focus:ring-offset-slate-950">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-500/15 text-emerald-300 ring-1 ring-inset ring-emerald-400/20">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8.5 10.5c.5 2 2.5 4 4.5 4.5l1.2-1.2a1 1 0 0 1 1-.22l2 .67a1 1 0 0 1 .68.95v1.3a1 1 0 0 1-1.1 1A11.5 11.5 0 0 1 6.5 6.1a1 1 0 0 1 1-1.1h1.3a1 1 0 0 1 .95.68l.67 2a1 1 0 0 1-.22 1L8.5 10.5Z" /></svg>
                        </span>
                        <span><span class="block text-[11px] font-bold uppercase tracking-widest text-slate-500">{{ __('messages.public.phone_label') }}</span><span class="mt-1 block text-sm font-semibold text-white group-hover:text-emerald-200">(21) 99999-9999</span></span>
                    </a>

                    <div class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/[0.04] p-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-cyan-500/15 text-cyan-300 ring-1 ring-inset ring-cyan-400/20">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21s6-5.1 6-11a6 6 0 1 0-12 0c0 5.9 6 11 6 11Z" /><circle cx="12" cy="10" r="2" stroke-width="1.8" /></svg>
                        </span>
                        <span><span class="block text-[11px] font-bold uppercase tracking-widest text-slate-500">{{ __('messages.public.location_label') }}</span><span class="mt-1 block text-sm font-semibold text-white">Seropédica, RJ</span></span>
                    </div>
                </div>

                <div class="mt-8 rounded-2xl border border-white/10 bg-slate-900/45 p-5">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-cyan-500/10 text-cyan-300"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l2.5 1.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg></span>
                        <div><p class="text-sm font-bold text-white">Atendimento com contexto</p><p class="mt-1 text-sm leading-6 text-slate-400">Envie os detalhes do que está acontecendo. Assim conseguimos direcionar sua solicitação com mais agilidade.</p></div>
                    </div>
                </div>
            </section>

            <section class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/80 p-6 shadow-2xl shadow-slate-950/40 backdrop-blur-xl sm:p-8 lg:p-10" aria-labelledby="contact-form-title">
                <div class="pointer-events-none absolute -right-24 -top-24 h-64 w-64 rounded-full bg-indigo-500/10 blur-3xl" aria-hidden="true"></div>
                <div class="relative">
                    @auth
                        @if(auth()->user()->isMaster())
                            <div class="flex min-h-[440px] flex-col items-center justify-center text-center">
                                <div class="flex h-20 w-20 items-center justify-center rounded-2xl border border-red-400/20 bg-red-500/10 text-red-300"><svg class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2Zm10-10V7a4 4 0 0 0-8 0v4h8Z" /></svg></div>
                                <h2 class="mt-6 text-2xl font-bold text-white">{{ __('messages.public.security_panel') }}</h2>
                                <p class="mt-3 max-w-sm text-sm leading-6 text-slate-400">{{ __('messages.public.security_panel_text') }}</p>
                                <a href="{{ route('master.dashboard') }}" class="mt-8 inline-flex items-center gap-2 rounded-xl bg-red-500 px-5 py-3 text-sm font-bold text-white transition hover:bg-red-400 focus:outline-none focus:ring-2 focus:ring-red-300 focus:ring-offset-2 focus:ring-offset-slate-900">Acessar Dashboard <span aria-hidden="true">→</span></a>
                            </div>
                        @elseif(auth()->user()->isAdmin())
                            <div class="flex min-h-[440px] flex-col items-center justify-center text-center">
                                <div class="flex h-20 w-20 items-center justify-center rounded-2xl border border-indigo-400/20 bg-indigo-500/10 text-indigo-300"><svg class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7Z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m19.4 15 .1.1a1.8 1.8 0 1 1-2.5 2.5l-.1-.1a1.8 1.8 0 0 0-3 .9v.1a1.8 1.8 0 1 1-3.6 0v-.1a1.8 1.8 0 0 0-3-.9l-.1.1a1.8 1.8 0 1 1-2.5-2.5l.1-.1a1.8 1.8 0 0 0-.9-3h-.1a1.8 1.8 0 1 1 0-3h.1a1.8 1.8 0 0 0 .9-3l-.1-.1A1.8 1.8 0 1 1 7.3 3.4l.1.1a1.8 1.8 0 0 0 3-.9v-.1a1.8 1.8 0 1 1 3.6 0v.1a1.8 1.8 0 0 0 3 .9l.1-.1a1.8 1.8 0 1 1 2.5 2.5l-.1.1a1.8 1.8 0 0 0 .9 3h.1a1.8 1.8 0 1 1 0 3h-.1a1.8 1.8 0 0 0-.9 3Z" /></svg></div>
                                <h2 class="mt-6 text-2xl font-bold text-white">{{ __('messages.public.admin_panel') }}</h2>
                                <p class="mt-3 max-w-sm text-sm leading-6 text-slate-400">{{ __('messages.public.admin_panel_text') }}</p>
                                <a href="{{ route('admin.dashboard') }}" class="mt-8 inline-flex items-center gap-2 rounded-xl bg-indigo-500 px-5 py-3 text-sm font-bold text-white transition hover:bg-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:ring-offset-2 focus:ring-offset-slate-900">Ir para Dashboard <span aria-hidden="true">→</span></a>
                            </div>
                        @else
                            <div class="flex min-h-[440px] flex-col items-center justify-center text-center">
                                <div class="flex h-20 w-20 items-center justify-center rounded-2xl border border-cyan-400/20 bg-cyan-500/10 text-cyan-300"><svg class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m5 12 4 4L19 6" /></svg></div>
                                <h2 class="mt-6 text-2xl font-bold text-white">{{ __('messages.public.already_client') }}</h2>
                                <p class="mt-3 max-w-sm text-sm leading-6 text-slate-400">{{ __('messages.public.client_contact_text') }}</p>
                                <a href="{{ route('client.tickets.create') }}" class="mt-8 inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-500 to-cyan-500 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-cyan-500/10 transition hover:-translate-y-0.5 hover:shadow-cyan-500/20 focus:outline-none focus:ring-2 focus:ring-cyan-300 focus:ring-offset-2 focus:ring-offset-slate-900">Abrir chamado no portal <span aria-hidden="true">→</span></a>
                            </div>
                        @endif
                    @else
                        <div class="mb-8">
                            <p class="text-sm font-semibold text-cyan-300">Envie sua mensagem</p>
                            <h2 id="contact-form-title" class="mt-2 text-2xl font-bold text-white sm:text-3xl">Conte como podemos ajudar</h2>
                            <p class="mt-3 text-sm leading-6 text-slate-400">Preencha os campos abaixo e nossa equipe retornará pelos dados informados.</p>
                        </div>

                        @if(session('success'))
                            <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-400/20 bg-emerald-500/10 p-4 text-sm text-emerald-200" role="status"><svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m5 12 4 4L19 6" /></svg><span>{{ session('success') }}</span></div>
                        @endif

                        @if($errors->any())
                            <div class="mb-6 rounded-2xl border border-red-400/20 bg-red-500/10 p-4 text-sm text-red-200" role="alert" aria-labelledby="contact-errors-title">
                                <p id="contact-errors-title" class="font-bold">Revise os campos destacados:</p>
                                <ul class="mt-2 list-disc space-y-1 pl-5 text-red-200/90">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                            </div>
                        @endif

                        <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                            @csrf
                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="contact-name" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('messages.public.name_label') }}</label>
                                    <input id="contact-name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required @error('name') aria-invalid="true" aria-describedby="contact-name-error" @enderror class="w-full rounded-xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-slate-100 placeholder:text-slate-600 outline-none transition focus:border-cyan-400/60 focus:ring-4 focus:ring-cyan-400/10" placeholder="Seu nome">
                                    @error('name') <p id="contact-name-error" class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="contact-phone" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('messages.public.phone_label_short') }}</label>
                                    <input id="contact-phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" @error('phone') aria-invalid="true" aria-describedby="contact-phone-error" @enderror class="w-full rounded-xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-slate-100 placeholder:text-slate-600 outline-none transition focus:border-cyan-400/60 focus:ring-4 focus:ring-cyan-400/10" placeholder="(21) 99999-9999">
                                    @error('phone') <p id="contact-phone-error" class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div>
                                <label for="contact-email" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('messages.public.email_label') }}</label>
                                <input id="contact-email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required @error('email') aria-invalid="true" aria-describedby="contact-email-error" @enderror class="w-full rounded-xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-slate-100 placeholder:text-slate-600 outline-none transition focus:border-cyan-400/60 focus:ring-4 focus:ring-cyan-400/10" placeholder="voce@empresa.com">
                                @error('email') <p id="contact-email-error" class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="contact-message" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('messages.public.message_label') }}</label>
                                <textarea id="contact-message" name="message" rows="6" minlength="10" required @error('message') aria-invalid="true" aria-describedby="contact-message-error" @enderror class="w-full resize-y rounded-xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm leading-6 text-slate-100 placeholder:text-slate-600 outline-none transition focus:border-cyan-400/60 focus:ring-4 focus:ring-cyan-400/10" placeholder="{{ __('messages.public.message_placeholder') }}">{{ old('message') }}</textarea>
                                @error('message') <p id="contact-message-error" class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                            </div>

                            <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-500 to-cyan-500 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-cyan-500/10 transition hover:-translate-y-0.5 hover:shadow-cyan-500/20 focus:outline-none focus:ring-2 focus:ring-cyan-300 focus:ring-offset-2 focus:ring-offset-slate-900">{{ __('messages.public.send_message') }} <span aria-hidden="true">→</span></button>
                        </form>
                    @endauth
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
