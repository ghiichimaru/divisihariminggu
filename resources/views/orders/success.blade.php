@extends('layouts.app')

@section('title', 'Pesanan Berhasil')

@section('content')
    <section class="mx-auto max-w-xl px-4 py-16 text-center sm:px-6">
        <div class="mx-auto mb-6 grid h-16 w-16 place-items-center border border-neutral-950 bg-neutral-950">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="h-8 w-8 text-white">
                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
            </svg>
        </div>
        <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Terima kasih!</h1>
        <p class="mt-3 text-sm text-neutral-500">
            Pesanan <span class="font-mono font-bold text-neutral-950">{{ $order->order_number }}</span>
            senilai <span class="font-mono font-bold text-neutral-950">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            telah dikonfirmasi.
        </p>

        <div class="mt-10 divide-y divide-neutral-950/10 border-y border-neutral-950/10 text-left">
            @foreach ($order->items as $item)
                <div class="flex items-center justify-between py-3 text-sm">
                    <span>
                        {{ $item->product_name }}
                        @if ($item->size)<span class="text-neutral-500">(Ukuran {{ $item->size }})</span>@endif
                        <span class="text-neutral-400">× {{ $item->quantity }}</span>
                    </span>
                    <span class="font-mono font-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
            @endforeach
            <div class="flex items-center justify-between py-3 text-sm font-bold">
                <span>Total</span>
                <span class="font-mono">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="mt-8">
            <a href="{{ route('products.index') }}" class="inline-block bg-neutral-950 px-8 py-3 text-sm font-bold uppercase tracking-wider text-white hover:bg-neutral-700">
                Kembali ke katalog
            </a>
        </div>
    </section>
@endsection
