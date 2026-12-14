<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="order-2 sm:order-1">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-cyan-400">{{ __('assets.import.eyebrow') }}</p>
                <h2 class="mt-1 text-xl font-bold text-white sm:text-2xl">{{ __('assets.import.title') }}</h2>
            </div>
            <a href="{{ route('admin.assets.index') }}" class="order-1 inline-flex w-fit items-center rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-semibold text-slate-300 transition hover:bg-white/10 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300 sm:order-2">
                <span aria-hidden="true" class="mr-2">←</span>
                {{ __('assets.ui.back_to_inventory') }}
            </a>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900/75 shadow-2xl shadow-slate-950/30">
                <div class="border-b border-white/10 px-5 py-6 sm:px-8 sm:py-7">
                    <div class="max-w-2xl">
                        <p class="text-sm font-semibold text-cyan-300">{{ __('assets.import.eyebrow') }}</p>
                        <h1 class="mt-2 text-2xl font-black tracking-tight text-white sm:text-3xl">{{ __('assets.import.title') }}</h1>
                        <p class="mt-3 text-sm leading-6 text-slate-400 sm:text-base">{{ __('assets.import.format_description') }}</p>
                    </div>
                </div>

                <div class="grid gap-6 p-5 sm:p-8 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)]">
                    <section aria-labelledby="import-format-title" class="rounded-2xl border border-cyan-400/15 bg-cyan-400/5 p-5 sm:p-6">
                        <div class="flex items-start gap-3">
                            <span aria-hidden="true" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-cyan-400/15 text-sm font-black text-cyan-200">1</span>
                            <div>
                                <h3 id="import-format-title" class="font-bold text-cyan-200">{{ __('assets.import.format_title') }}</h3>
                                <p class="mt-2 text-sm leading-6 text-slate-300">{{ __('assets.import.format_description') }}</p>
                            </div>
                        </div>
                        <div class="mt-5 rounded-xl border border-white/10 bg-slate-950/40 p-4">
                            <code class="mt-2 block break-all text-xs leading-5 text-slate-300">name,tag,type,brand,model,serial_number,status,purchase_date,warranty_expiration,user_email,branch_code,sector_name,notes</code>
                        </div>
                        <p class="mt-4 text-xs leading-5 text-slate-500">{{ __('assets.import.limit_hint') }}</p>
                    </section>

                    <section aria-labelledby="import-file-title" class="rounded-2xl border border-white/10 bg-slate-950/25 p-5 sm:p-6">
                        <div class="flex items-start gap-3">
                            <span aria-hidden="true" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-indigo-400/15 text-sm font-black text-indigo-200">2</span>
                            <div>
                                <h3 id="import-file-title" class="font-bold text-white">{{ __('assets.import.file_label') }}</h3>
                                <p class="mt-2 text-sm leading-6 text-slate-400">{{ __('assets.import.limit_hint') }}</p>
                            </div>
                        </div>

                        @if(session('import_errors'))
                            <div role="alert" aria-labelledby="import-validation-title" class="mt-5 rounded-xl border border-rose-400/20 bg-rose-500/10 p-4 text-sm text-rose-200">
                                <p id="import-validation-title" class="font-bold">{{ __('assets.import.validation_title') }}</p>
                                <ul class="mt-2 max-h-56 list-disc space-y-1 overflow-y-auto pl-5">
                                    @foreach(session('import_errors') as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <p class="mt-3 text-xs text-rose-300">{{ __('assets.import.atomic_hint') }}</p>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('admin.assets.import.store') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
                            @csrf
                            <div>
                                <label for="asset-import-file" class="mb-2 block text-sm font-bold text-slate-200">{{ __('assets.import.file_label') }}</label>
                                <input id="asset-import-file" type="file" name="file" accept=".csv,.txt,text/csv" required aria-describedby="asset-import-help @error('file') asset-import-file-error @enderror" class="block min-h-14 w-full cursor-pointer rounded-xl border border-dashed border-cyan-400/30 bg-slate-900/70 px-3 py-3 text-sm text-slate-300 transition hover:border-cyan-300/60 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300 file:mr-3 file:rounded-lg file:border-0 file:bg-cyan-600 file:px-3 file:py-2 file:text-xs file:font-bold file:text-white file:transition hover:file:bg-cyan-500">
                                <p id="asset-import-help" class="mt-2 text-xs leading-5 text-slate-500">{{ __('assets.import.format_description') }}</p>
                                @error('file')
                                    <p id="asset-import-file-error" role="alert" class="mt-2 text-sm text-rose-300">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex flex-col-reverse gap-3 border-t border-white/10 pt-5 sm:flex-row sm:items-center sm:justify-end">
                                <a href="{{ route('admin.assets.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-400 transition hover:bg-white/5 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300">{{ __('assets.ui.cancel') }}</a>
                                <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-cyan-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-cyan-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300">{{ __('assets.import.submit') }}</button>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
