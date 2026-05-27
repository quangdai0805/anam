@php
    $current = app()->getLocale();
@endphp

<div class="flex items-center rounded-full border border-white/15 bg-card p-0.5" role="group" aria-label="Language">
    <a
        href="{{ route('locale.switch', 'vi') }}"
        class="flex items-center gap-1 rounded-full px-2.5 py-1.5 text-xs font-bold transition sm:px-3 sm:text-sm {{ $current === 'vi' ? 'bg-primary text-white' : 'text-zinc-400 hover:text-white' }}"
        @if ($current === 'vi') aria-current="true" @endif
    >
        <span aria-hidden="true">🇻🇳</span>
        <span>VI</span>
    </a>
    <a
        href="{{ route('locale.switch', 'en') }}"
        class="flex items-center gap-1 rounded-full px-2.5 py-1.5 text-xs font-bold transition sm:px-3 sm:text-sm {{ $current === 'en' ? 'bg-primary text-white' : 'text-zinc-400 hover:text-white' }}"
        @if ($current === 'en') aria-current="true" @endif
    >
        <span aria-hidden="true">🇬🇧</span>
        <span>EN</span>
    </a>
</div>
