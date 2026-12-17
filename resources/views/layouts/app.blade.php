<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', config('app.name')) — DivisiHariMinggu</title>
        <meta name="description" content="Jersey running & perlengkapan lari. Monokrom, hitam putih.">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&family=jetbrains-mono:500,700" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white text-neutral-950 antialiased">
        <header class="sticky top-0 z-40 border-b border-neutral-950/10 bg-white/90 backdrop-blur">
            <nav class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
                <a href="{{ route('products.index') }}" class="flex items-center gap-2 font-mono text-sm font-bold tracking-tighter uppercase">
                    <span class="grid h-7 w-7 place-items-center bg-neutral-950 text-white">D</span>
                    DivisiHariMinggu
                </a>
                <div class="flex items-center gap-4 sm:gap-6">
                    <a href="{{ route('products.index') }}" class="hidden text-sm font-medium hover:underline underline-offset-4 sm:block">Katalog</a>
                    <a href="{{ route('cart.index') }}" class="relative inline-flex items-center gap-2 text-sm font-medium hover:underline underline-offset-4">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                        </svg>
                        Keranjang
                        @if (session()->has('cart.items') && array_sum(session('cart.items')) > 0)
                            <span class="absolute -top-2 -right-3 grid h-5 min-w-5 place-items-center rounded-full bg-neutral-950 px-1 text-[11px] font-bold text-white">
                                {{ array_sum(session('cart.items')) }}
                            </span>
                        @endif
                    </a>
                </div>
            </nav>
        </header>

        <main>
            @if (session('status'))
                <div class="mx-auto mt-6 max-w-6xl px-4 sm:px-6">
                    <div class="border border-neutral-950 bg-neutral-950 px-4 py-3 text-sm text-white">
                        {{ session('status') }}
                    </div>
                </div>
            @endif
            @if (session('error'))
                <div class="mx-auto mt-6 max-w-6xl px-4 sm:px-6">
                    <div class="border border-neutral-950 px-4 py-3 text-sm">
                        {{ session('error') }}
                    </div>
                </div>
            @endif
            @yield('content')
        </main>

        <footer class="mt-24 border-t border-neutral-950/10">
            <div class="mx-auto flex max-w-6xl flex-col gap-2 px-4 py-10 text-sm text-neutral-500 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <span class="font-mono font-bold tracking-tighter uppercase text-neutral-950">DivisiHariMinggu</span>
                <span>Jersey running & perlengkapan lari. Hitam putih selamanya.</span>
            </div>
            <div class="border-t border-neutral-950/10">
                <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 text-xs text-neutral-400 sm:px-6">
                    <span>© {{ date('Y') }} DivisiHariMinggu</span>
                    <a href="{{ url('/admin') }}" class="hover:text-neutral-950 hover:underline">Area Admin</a>
                </div>
            </div>
        </footer>

        @stack('scripts')
    </body>
</html>
