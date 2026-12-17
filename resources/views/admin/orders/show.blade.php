@extends('admin.layouts.app')

@section('title', 'Pesanan '.$order->order_number)

@section('content')
    <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium text-neutral-500 hover:underline">← Kembali ke pesanan</a>

    <div class="mt-2 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-3xl font-bold tracking-tight">{{ $order->order_number }}</h1>
        <x-order-status :status="$order->status" />
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <section class="border border-neutral-950/10 bg-white p-6">
                <h2 class="font-mono text-xs font-bold uppercase tracking-[0.3em] text-neutral-500">Item</h2>
                <div class="mt-4 divide-y divide-neutral-950/10">
                    @foreach ($order->items as $item)
                        <div class="flex items-center justify-between gap-4 py-3 text-sm">
                            <div>
                                <p class="font-semibold">{{ $item->product_name }}</p>
                                <p class="text-xs text-neutral-400">
                                    @if ($item->size)Ukuran {{ $item->size }} · @endif{{ $item->quantity }} × Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                </p>
                            </div>
                            <span class="font-mono font-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 flex items-center justify-between border-t border-neutral-950 pt-4 text-sm font-bold">
                    <span>Total</span>
                    <span class="font-mono text-xl">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </section>

            <section class="border border-neutral-950/10 bg-white p-6">
                <h2 class="font-mono text-xs font-bold uppercase tracking-[0.3em] text-neutral-500">Pengiriman</h2>
                <div class="mt-4 space-y-2 text-sm">
                    <p><span class="font-semibold">{{ $order->customer_name }}</span></p>
                    <p>{{ $order->customer_email }} · {{ $order->customer_phone }}</p>
                    <p class="text-neutral-600">{{ $order->shipping_address }}</p>
                </div>
            </section>
        </div>

        <div class="space-y-6">
            <section class="border border-neutral-950/10 bg-white p-6">
                <h2 class="font-mono text-xs font-bold uppercase tracking-[0.3em] text-neutral-500">Ubah status</h2>
                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="mt-4 space-y-3">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="w-full border border-neutral-950/20 bg-white px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
                        @foreach (['pending' => 'Pending', 'paid' => 'Dibayar', 'expired' => 'Kadaluarsa', 'failed' => 'Gagal'] as $value => $label)
                            <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="w-full bg-neutral-950 px-4 py-3 text-sm font-bold uppercase tracking-wider text-white hover:bg-neutral-700">
                        Simpan status
                    </button>
                </form>
                <p class="mt-3 text-xs text-neutral-400">Menandai sebagai "Dibayar" akan mengurangi stok produk.</p>
            </section>

            <section class="border border-neutral-950/10 bg-white p-6">
                <h2 class="font-mono text-xs font-bold uppercase tracking-[0.3em] text-neutral-500">Pembayaran</h2>
                <dl class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-neutral-500">Metode</dt><dd class="font-medium">{{ $order->payment_type ?? '—' }}</dd></div>
                    <div class="flex justify-between"><dt class="text-neutral-500">Transaksi</dt><dd class="font-mono">{{ $order->transaction_id ?? '—' }}</dd></div>
                    <div class="flex justify-between"><dt class="text-neutral-500">Dibayar</dt><dd>{{ $order->paid_at?->format('d M Y, H:i') ?? '—' }}</dd></div>
                </dl>
            </section>
        </div>
    </div>
@endsection
