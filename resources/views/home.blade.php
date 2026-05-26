@extends('layouts.app')

@section('title', config('app.name') . ' — Hoàn phí giao dịch')

@section('content')
    {{-- Hero --}}
    <section class="relative overflow-hidden px-4 pb-16 pt-12 sm:px-6 sm:pt-16 lg:px-8 lg:pt-20">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(248,184,3,0.12)_0%,_transparent_55%)]"></div>
        <div class="relative mx-auto max-w-4xl text-center">
            <p class="mb-4 inline-block rounded-full border border-gold/30 bg-gold/10 px-4 py-1 text-xs font-medium uppercase tracking-widest text-gold">
                Hoàn phí giao dịch
            </p>
            <h1 class="text-3xl font-bold leading-tight sm:text-4xl lg:text-5xl">
                Hệ thống <span class="text-gold">HOÀN PHÍ</span><br>
                <span class="text-gold">GIAO DỊCH</span> uy tín
            </h1>
            <p class="mx-auto mt-6 max-w-2xl text-base leading-relaxed text-zinc-400 sm:text-lg">
                Đăng ký sàn qua link giới thiệu để nhận hoàn phí giao dịch lên đến
                <strong class="text-gold">65%</strong> — đơn giản, minh bạch, không cần tài khoản.
            </p>
            <a
                href="#exchanges"
                class="mt-8 inline-flex items-center gap-2 rounded-full bg-gold px-8 py-3 text-base font-semibold text-black transition hover:bg-gold-light"
            >
                Bắt đầu ngay
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </a>
        </div>

        {{-- Exchange logos marquee --}}
        <div class="relative mx-auto mt-14 max-w-5xl overflow-hidden">
            <div class="flex animate-marquee gap-8 whitespace-nowrap opacity-60">
                @foreach ($exchanges->where('category', 'cex') as $exchange)
                    <span class="text-sm font-medium text-zinc-500">{{ $exchange['name'] }}</span>
                @endforeach
                @foreach ($exchanges->where('category', 'cex') as $exchange)
                    <span class="text-sm font-medium text-zinc-500" aria-hidden="true">{{ $exchange['name'] }}</span>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="border-y border-white/10 bg-card/50 px-4 py-10 sm:px-6 lg:px-8">
        <div class="mx-auto grid max-w-5xl gap-6 sm:grid-cols-3">
            <div class="text-center">
                <p class="text-3xl font-bold text-gold">65%</p>
                <p class="mt-1 text-sm text-zinc-400">Hoàn phí tối đa</p>
            </div>
            <div class="text-center">
                <p class="text-3xl font-bold text-gold">{{ $exchanges->count() }}+</p>
                <p class="mt-1 text-sm text-zinc-400">Sàn hỗ trợ</p>
            </div>
            <div class="text-center">
                <p class="text-3xl font-bold text-gold">24/7</p>
                <p class="mt-1 text-sm text-zinc-400">Link ref luôn sẵn sàng</p>
            </div>
        </div>
    </section>

    {{-- Exchange grid --}}
    <section id="exchanges" class="px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="mx-auto max-w-7xl">
            <h2 class="text-center text-2xl font-bold sm:text-3xl">
                Tổng hợp hoàn phí các sàn giao dịch
            </h2>

            {{-- Category tabs --}}
            <div class="mt-8 flex justify-center">
                <div class="inline-flex rounded-full border border-white/10 bg-card p-1" role="tablist">
                    @foreach ($categories as $key => $label)
                        <button
                            type="button"
                            role="tab"
                            data-tab="{{ $key }}"
                            class="tab-btn rounded-full px-5 py-2 text-sm font-medium transition {{ $loop->first ? 'bg-gold text-black' : 'text-zinc-400 hover:text-white' }}"
                            aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Cards grid --}}
            <div id="exchange-grid" class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($exchanges as $exchange)
                    <x-exchange-card :exchange="$exchange" />
                @endforeach
            </div>

            <p id="empty-state" class="mt-10 hidden text-center text-zinc-500">
                Không có sàn trong danh mục này.
            </p>
        </div>
    </section>

    {{-- Why choose us --}}
    <section class="border-t border-white/10 bg-card/30 px-4 py-16 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-5xl">
            <h2 class="text-center text-2xl font-bold sm:text-3xl">Tại sao chọn {{ config('app.name') }}?</h2>
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['title' => 'Hoàn phí đa dạng', 'desc' => 'Hỗ trợ CEX, DEX và Forex với mức % cạnh tranh nhất.'],
                    ['title' => 'Link ref minh bạch', 'desc' => 'Mã giới thiệu và link đăng ký rõ ràng trên từng thẻ sàn.'],
                    ['title' => 'Đơn giản, nhanh chóng', 'desc' => 'Không cần đăng nhập — chọn sàn, sao chép mã và đăng ký ngay.'],
                ] as $feature)
                    <div class="rounded-2xl border border-white/10 bg-surface p-6">
                        <h3 class="font-semibold text-gold">{{ $feature['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-zinc-400">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
