<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Dashboard') — Admin DivisiHariMinggu</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&family=jetbrains-mono:500,700" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-neutral-100 text-neutral-950 antialiased">
        <div class="flex min-h-screen">
            <aside class="w-60 shrink-0 border-r border-neutral-950/10 bg-white">
                <div class="flex h-16 items-center gap-2 border-b border-neutral-950/10 px-5 font-mono text-sm font-bold uppercase tracking-tighter">
                    <span class="grid h-7 w-7 place-items-center bg-neutral-950 text-white">D</span>
                    Admin
                </div>
                <nav class="space-y-1 p-4 text-sm">
                    @php $route = request()->route()?->getName(); @endphp
                    @php
                        $links = [
                            'admin.dashboard' => ['Dashboard', 'admin.dashboard'],
                            'admin.products.index' => ['Produk', 'admin.products.*'],
                            'admin.categories.index' => ['Kategori', 'admin.categories.*'],
                            'admin.sizes.index' => ['Ukuran', 'admin.sizes.*'],
                            'admin.orders.index' => ['Pesanan', 'admin.orders.*'],
                            'admin.settings.index' => ['Pengaturan', 'admin.settings.*'],
                        ];
                    @endphp
                    @foreach ($links as $name => [$label, $pattern])
                        @php $active = $pattern !== $name ? str($route)->startsWith(str($pattern)->before('*')) : $route === $name; @endphp
                        <a href="{{ route($name) }}"
                           class="block px-4 py-2 font-medium {{ $active ? 'bg-neutral-950 text-white' : 'text-neutral-600 hover:bg-neutral-100' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>
                <div class="mt-auto border-t border-neutral-950/10 p-4">
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2 text-left text-sm font-medium text-neutral-600 hover:bg-neutral-100">Keluar</button>
                    </form>
                    <a href="{{ route('products.index') }}" target="_blank" class="mt-1 block px-4 py-2 text-sm font-medium text-neutral-400 hover:bg-neutral-100">Lihat toko ↗</a>
                </div>
            </aside>

            <main class="flex-1">
                <div class="mx-auto max-w-6xl px-6 py-8 lg:px-10">
                    @if (session('status'))
                        <div class="mb-6 border border-neutral-950 bg-neutral-950 px-4 py-3 text-sm text-white">
                            {{ session('status') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="mb-6 border border-neutral-950 px-4 py-3 text-sm">
                            {{ session('error') }}
                        </div>
                    @endif
                    @yield('content')
                </div>
            </main>
        </div>
        @stack('scripts')
    </body>
</html>
