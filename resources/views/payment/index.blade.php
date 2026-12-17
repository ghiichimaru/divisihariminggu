@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
    <section class="mx-auto max-w-xl px-4 py-16 text-center sm:px-6">
        <h1 class="text-3xl font-bold tracking-tight">Selesaikan pembayaran</h1>
        <p class="mt-3 text-sm text-neutral-500">
            Pesanan <span class="font-mono font-bold text-neutral-950">{{ $order->order_number }}</span>
        </p>
        <p class="mt-1 font-mono text-2xl font-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</p>

        <div class="mt-8 border border-neutral-950/10 p-6">
            <p class="text-sm text-neutral-600">Jendela pembayaran Midtrans akan terbuka. Jika tertutup otomatis, klik tombol di bawah.</p>
            <a href="{{ $order->payment_url }}" id="snap-redirect" class="mt-4 inline-block bg-neutral-950 px-8 py-3 text-sm font-bold uppercase tracking-wider text-white hover:bg-neutral-700">
                Buka pembayaran
            </a>
            <button id="snap-button" type="button" class="mt-3 hidden w-full border border-neutral-950 px-8 py-3 text-sm font-bold uppercase tracking-wider hover:bg-neutral-100">
                Pay with Snap
            </button>
        </div>

        <p class="mt-6 text-xs text-neutral-400">
            Setelah membayar, halaman akan otomatis mengarah ke konfirmasi. Butuh bantuan? Hubungi admin.
        </p>
    </section>
@endsection

@push('scripts')
    <script src="{{ $snapUrl }}" data-client-key="{{ $clientKey }}"></script>
    <script>
        const token = @json($snapToken);
        const successUrl = @json(route('order.success', $order));
        const button = document.getElementById('snap-button');

        button.classList.remove('hidden');

        const openSnap = () => {
            if (window.snap) {
                window.snap.pay(token, {
                    onSuccess: () => { window.location.href = successUrl; },
                    onPending: () => { window.location.href = successUrl; },
                    onError: () => { window.location.href = successUrl; },
                    onClose: () => { window.location.href = @json(route('payment.show', $order)); },
                });
            }
        };

        button.addEventListener('click', openSnap);
        window.addEventListener('load', () => setTimeout(openSnap, 300));
    </script>
@endpush
