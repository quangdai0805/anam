<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Hoàn phí giao dịch các sàn Crypto & Forex — đăng ký qua link giới thiệu.">
    <title>@yield('title', config('app.name'))</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-white antialiased min-h-screen">
    <header class="sticky top-0 z-50 border-b border-white/10 bg-surface/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-gold text-sm font-bold text-black">A</span>
                <span class="text-lg font-semibold tracking-tight">{{ config('app.name') }}</span>
            </a>
            <a href="#exchanges" class="rounded-full bg-gold px-5 py-2 text-sm font-semibold text-black transition hover:bg-gold-light">
                Xem các sàn
            </a>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="border-t border-white/10 py-8">
        <div class="mx-auto max-w-7xl px-4 text-center text-sm text-zinc-500 sm:px-6 lg:px-8">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Hoàn phí giao dịch qua link giới thiệu.</p>
        </div>
    </footer>

    <div id="toast" class="pointer-events-none fixed bottom-6 left-1/2 z-[100] -translate-x-1/2 translate-y-4 rounded-full bg-gold px-6 py-2.5 text-sm font-semibold text-black opacity-0 shadow-lg transition-all duration-300" role="status" aria-live="polite">
        Đã sao chép mã giới thiệu!
    </div>

    @stack('scripts')
</body>
</html>
