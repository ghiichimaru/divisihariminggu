@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <section class="mx-auto grid max-w-6xl gap-10 px-4 py-10 sm:px-6 lg:grid-cols-5 lg:gap-16">
        <div class="lg:col-span-3">
            <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Checkout</h1>
            <p class="mt-2 text-sm text-neutral-500">Isi data pengiriman. Pembayaran dilakukan lewat Midtrans setelah pesanan dibuat.</p>

            <form method="POST" action="{{ route('checkout.store') }}" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label for="name" class="mb-1.5 block text-xs font-bold uppercase tracking-wider">Nama lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required
                           class="w-full border border-neutral-950/20 px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
                    @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="email" class="mb-1.5 block text-xs font-bold uppercase tracking-wider">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required
                               class="w-full border border-neutral-950/20 px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
                        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="phone" class="mb-1.5 block text-xs font-bold uppercase tracking-wider">No. HP / WA</label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required
                               class="w-full border border-neutral-950/20 px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
                        @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label for="address" class="mb-1.5 block text-xs font-bold uppercase tracking-wider">Alamat pengiriman</label>
                    <textarea id="address" name="address" rows="3" required
                              class="w-full border border-neutral-950/20 px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">{{ old('address') }}</textarea>
                    @error('address')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="w-full bg-neutral-950 px-6 py-4 text-sm font-bold uppercase tracking-wider text-white transition hover:bg-neutral-700">
                    Buat pesanan & lanjut bayar
                </button>
            </form>
        </div>

        <aside class="h-fit border border-neutral-950/10 p-6 lg:col-span-2">
            <h2 class="font-mono text-xs font-bold uppercase tracking-[0.3em] text-neutral-500">Ringkasan</h2>
            <div class="mt-4 divide-y divide-neutral-950/10">
                @foreach ($items as $item)
                    <div class="flex items-center justify-between gap-4 py-3 text-sm">
                        <span class="flex-1">
                            {{ $item['product']->name }}
                            @if ($item['size'])<span class="text-neutral-400">(Ukuran {{ $item['size'] }})</span>@endif
                            <span class="text-neutral-400">× {{ $item['quantity'] }}</span>
                        </span>
                        <span class="font-mono font-bold">Rp {{ number_format($item['product']->price * $item['quantity'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 flex items-center justify-between border-t border-neutral-950 pt-4">
                <span class="text-sm font-bold uppercase tracking-wider">Total</span>
                <span class="font-mono text-2xl font-bold">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </aside>
    </section>
@endsection
