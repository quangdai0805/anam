<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ __('messages.meta_description') }}">
    <title>@yield('title', config('app.name'))</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-white antialiased min-h-screen">
    <header class="sticky top-0 z-50 border-b border-white/10 bg-surface/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2.5">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary text-sm font-extrabold text-white">QD</span>
                <span class="truncate text-base font-bold tracking-tight sm:text-lg">
                    <span class="text-white">Quang</span><span class="text-primary">Dai</span>
                </span>
            </a>

            <nav class="hidden items-center gap-6 text-sm font-medium text-zinc-400 lg:flex">
                <a href="#exchanges" class="transition hover:text-white">{{ __('messages.nav_exchanges') }}</a>
                <a href="#exchanges" class="transition hover:text-white">{{ __('messages.nav_cashback') }}</a>
            </nav>

            <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                <x-language-switcher />
                <a href="#exchanges" class="hidden rounded-full bg-primary px-4 py-2 text-sm font-semibold text-white transition hover:bg-primary-hover md:inline-flex md:px-5">
                    {{ __('messages.nav_view_exchanges') }}
                </a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="border-t border-white/10 py-8">
        <div class="mx-auto max-w-7xl px-4 text-center text-sm text-zinc-500 sm:px-6 lg:px-8">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. {{ __('messages.footer_text') }}</p>
        </div>
    </footer>

    <div
        id="toast"
        data-message="{{ __('messages.toast_copied') }}"
        class="pointer-events-none fixed bottom-6 left-1/2 z-[100] -translate-x-1/2 translate-y-4 rounded-full bg-primary px-6 py-2.5 text-sm font-semibold text-white opacity-0 shadow-lg shadow-primary/30 transition-all duration-300"
        role="status"
        aria-live="polite"
    >
        {{ __('messages.toast_copied') }}
    </div>

    @stack('scripts')
</body>
</html>
