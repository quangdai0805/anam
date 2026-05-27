@extends('layouts.app')

@section('title', config('app.name') . ' — ' . __('messages.page_title'))

@section('content')
    {{-- Hero --}}
    <section class="relative overflow-hidden px-4 pb-16 pt-12 sm:px-6 sm:pt-16 lg:px-8 lg:pt-24">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_rgba(239,68,68,0.18)_0%,_transparent_50%)]"></div>
        <div class="pointer-events-none absolute -left-32 top-20 h-64 w-64 rounded-full bg-primary/10 blur-3xl"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-2 lg:gap-16">
            <div class="text-center lg:text-left">
                <p class="mb-5 inline-flex items-center gap-2 rounded-full border border-primary/40 bg-primary/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-primary">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
                    {{ __('messages.hero_badge') }}
                </p>

                <h1 class="text-4xl font-extrabold leading-[1.05] sm:text-5xl lg:text-6xl xl:text-7xl">
                    <span class="text-white">{{ __('messages.hero_title_1') }}</span><br>
                    <span class="text-primary">{{ __('messages.hero_title_2') }}</span>
                    <span class="text-white">{{ __('messages.hero_title_3') }}</span>
                </h1>

                <p class="mx-auto mt-6 max-w-xl text-base leading-relaxed text-zinc-400 sm:text-lg lg:mx-0">
                    {!! __('messages.hero_desc', ['percent' => '<strong class="font-bold text-primary">65%</strong>']) !!}
                </p>

                <div class="mt-8 flex flex-col items-center gap-3 sm:flex-row lg:justify-start">
                    <a
                        href="#exchanges"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-primary px-8 py-3.5 text-base font-bold text-white transition hover:bg-primary-hover sm:w-auto"
                    >
                        {{ __('messages.hero_cta_start') }}
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                    <a
                        href="#exchanges"
                        class="inline-flex w-full items-center justify-center rounded-full border border-white/20 px-8 py-3.5 text-base font-semibold text-zinc-300 transition hover:border-white/40 hover:text-white sm:w-auto"
                    >
                        {{ __('messages.hero_cta_exchanges') }}
                    </a>
                </div>
            </div>

            <div class="relative hidden lg:block">
                <div class="absolute inset-0 rounded-3xl bg-gradient-to-br from-primary/20 via-transparent to-transparent"></div>
                <div class="relative flex aspect-square items-center justify-center rounded-3xl border border-white/10 bg-card/50 p-12">
                    <div class="text-center">
                        <p class="text-7xl font-extrabold text-primary">65%</p>
                        <p class="mt-2 text-lg font-semibold text-zinc-300">{{ __('messages.hero_stat_max') }}</p>
                        <p class="mt-4 text-sm text-zinc-500">{{ __('messages.hero_stat_exchanges', ['count' => $exchanges->count()]) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative mx-auto mt-16 max-w-5xl overflow-hidden">
            <div class="flex animate-marquee gap-8 whitespace-nowrap opacity-50">
                @foreach ($exchanges->where('category', 'cex') as $exchange)
                    <span class="text-sm font-semibold text-zinc-500">{{ $exchange['name'] }}</span>
                @endforeach
                @foreach ($exchanges->where('category', 'cex') as $exchange)
                    <span class="text-sm font-semibold text-zinc-500" aria-hidden="true">{{ $exchange['name'] }}</span>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="border-y border-white/10 bg-card/50 px-4 py-10 sm:px-6 lg:px-8">
        <div class="mx-auto grid max-w-5xl gap-6 sm:grid-cols-3">
            <div class="text-center">
                <p class="text-3xl font-extrabold text-primary">65%</p>
                <p class="mt-1 text-sm font-medium text-zinc-400">{{ __('messages.stat_max') }}</p>
            </div>
            <div class="text-center">
                <p class="text-3xl font-extrabold text-primary">{{ $exchanges->count() }}+</p>
                <p class="mt-1 text-sm font-medium text-zinc-400">{{ __('messages.stat_exchanges') }}</p>
            </div>
            <div class="text-center">
                <p class="text-3xl font-extrabold text-primary">24/7</p>
                <p class="mt-1 text-sm font-medium text-zinc-400">{{ __('messages.stat_ref') }}</p>
            </div>
        </div>
    </section>

    {{-- Exchange grid --}}
    <section id="exchanges" class="px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="mx-auto max-w-7xl">
            <h2 class="text-center text-2xl font-extrabold sm:text-3xl lg:text-4xl">
                {{ __('messages.exchanges_title') }}
            </h2>

            <div class="mt-8 flex justify-center">
                <div class="inline-flex rounded-full border border-white/10 bg-card p-1" role="tablist">
                    @foreach ($categories as $key => $label)
                        <button
                            type="button"
                            role="tab"
                            data-tab="{{ $key }}"
                            class="tab-btn rounded-full px-5 py-2 text-sm font-semibold transition {{ $loop->first ? 'bg-primary text-white' : 'text-zinc-400 hover:text-white' }}"
                            aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div id="exchange-grid" class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($exchanges as $exchange)
                    <x-exchange-card :exchange="$exchange" />
                @endforeach
            </div>

            <p id="empty-state" class="mt-10 hidden text-center text-zinc-500">
                {{ __('messages.exchanges_empty') }}
            </p>
        </div>
    </section>

    {{-- Why choose us --}}
    <section class="border-t border-white/10 bg-card/30 px-4 py-16 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-5xl">
            <h2 class="text-center text-2xl font-extrabold sm:text-3xl">
                {{ __('messages.why_title', ['name' => config('app.name')]) }}
            </h2>
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['title' => __('messages.why_1_title'), 'desc' => __('messages.why_1_desc')],
                    ['title' => __('messages.why_2_title'), 'desc' => __('messages.why_2_desc')],
                    ['title' => __('messages.why_3_title'), 'desc' => __('messages.why_3_desc')],
                ] as $feature)
                    <div class="rounded-2xl border border-white/10 bg-surface p-6 transition hover:border-primary/30">
                        <h3 class="font-bold text-primary">{{ $feature['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-zinc-400">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
