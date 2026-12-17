<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Masuk — Admin DivisiHariMinggu</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&family=jetbrains-mono:500,700" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="flex min-h-screen items-center justify-center bg-neutral-950 p-6 text-neutral-950 antialiased">
        <div class="w-full max-w-sm border border-neutral-700 bg-white p-8">
            <div class="mb-6 flex items-center gap-2 font-mono text-sm font-bold uppercase tracking-tighter">
                <span class="grid h-8 w-8 place-items-center bg-neutral-950 text-white">D</span>
                DivisiHariMinggu
            </div>
            <h1 class="text-2xl font-bold tracking-tight">Area Admin</h1>
            <p class="mt-1 text-sm text-neutral-500">Masuk untuk mengelola toko.</p>

            @if ($errors->any())
                <div class="mt-4 border border-neutral-950 px-4 py-3 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.authenticate') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="username" class="mb-1.5 block text-xs font-bold uppercase tracking-wider">Username</label>
                    <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus
                           class="w-full border border-neutral-950/20 px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
                </div>
                <div>
                    <label for="password" class="mb-1.5 block text-xs font-bold uppercase tracking-wider">Password</label>
                    <input id="password" name="password" type="password" required
                           class="w-full border border-neutral-950/20 px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
                </div>
                <button type="submit" class="w-full bg-neutral-950 px-6 py-3 text-sm font-bold uppercase tracking-wider text-white transition hover:bg-neutral-700">
                    Masuk
                </button>
            </form>

            <a href="{{ route('products.index') }}" class="mt-4 block text-center text-xs text-neutral-400 hover:underline">← Kembali ke toko</a>
        </div>
    </body>
</html>
