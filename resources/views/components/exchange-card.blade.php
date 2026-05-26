@props(['exchange'])

<article
    class="exchange-card group overflow-hidden rounded-2xl border border-white/10 bg-card transition hover:border-gold/40 hover:shadow-[0_0_30px_rgba(248,184,3,0.08)] {{ $exchange['category'] !== 'cex' ? 'hidden-card' : '' }}"
    data-category="{{ $exchange['category'] }}"
>
    {{-- Khung logo: căn giữa, không zoom (giống trang mẫu) --}}
    <div
        class="relative flex aspect-[4/3] items-center justify-center overflow-hidden border-b border-white/10"
        style="background-color: {{ $exchange['logo_bg'] ?? '#0a0a0a' }}"
    >
        <span class="absolute right-3 top-3 z-10 rounded-full border border-gold/60 bg-black/50 px-2.5 py-0.5 text-[10px] font-medium uppercase tracking-wide text-gold backdrop-blur-sm">
            {{ $exchange['category_label'] }}
        </span>

        @if (!empty($exchange['logo_file']))
            <img
                src="{{ asset('images/exchanges/' . $exchange['logo_file']) }}"
                alt="{{ $exchange['name'] }}"
                class="h-full w-full object-contain object-center"
                loading="lazy"
            >
        @elseif (!empty($exchange['logo']))
            <div
                class="absolute inset-0 flex items-center justify-center"
                style="background-color: {{ $exchange['logo_bg'] ?? '#000' }}"
            >
                <img
                    src="https://cdn.jsdelivr.net/npm/simple-icons@v11/icons/{{ $exchange['logo'] }}.svg"
                    alt="{{ $exchange['name'] }}"
                    class="h-16 w-16 brightness-0 invert"
                    loading="lazy"
                >
            </div>
        @else
            <div
                class="absolute inset-0 flex items-center justify-center"
                style="background-color: {{ $exchange['logo_bg'] ?? '#1a1a1a' }}"
            >
                <span class="text-2xl font-bold text-white">{{ $exchange['name'] }}</span>
            </div>
        @endif
    </div>

    {{-- Info area --}}
    <div class="space-y-3 p-4 sm:p-5">
        <h3 class="text-lg font-bold text-white">{{ $exchange['name'] }}</h3>

        <div class="space-y-1">
            <p class="text-xs text-zinc-400">Mã Giới Thiệu:</p>
            <button
                type="button"
                class="copy-code inline-flex w-full items-center justify-between gap-2 rounded-lg border border-gold/30 bg-gold/10 px-3 py-2 text-left transition hover:bg-gold/20"
                data-code="{{ $exchange['referral_code'] }}"
                title="Nhấn để sao chép"
            >
                <span class="font-semibold text-gold">{{ $exchange['referral_code'] }}</span>
                <svg class="h-4 w-4 shrink-0 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                </svg>
            </button>
        </div>

        <div class="space-y-0.5">
            <p class="text-xs text-zinc-400">Cơ Chế Hoàn Phí:</p>
            <p class="text-base font-semibold text-gold">{{ $exchange['refund_rate'] }}</p>
        </div>

        <div class="flex gap-2 pt-1">
            <a
                href="{{ $exchange['register_url'] }}"
                target="_blank"
                rel="noopener noreferrer"
                class="flex flex-1 items-center justify-center rounded-lg bg-gold px-3 py-2.5 text-center text-sm font-semibold text-black transition hover:bg-gold-light"
            >
                Đăng ký ngay
            </a>
            @if ($exchange['guide_url'] !== '#')
                <a
                    href="{{ $exchange['guide_url'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex flex-1 items-center justify-center rounded-lg border border-white/20 px-3 py-2.5 text-center text-sm font-medium text-white transition hover:border-white/40 hover:bg-white/5"
                >
                    Hướng dẫn
                </a>
            @endif
        </div>
    </div>
</article>
