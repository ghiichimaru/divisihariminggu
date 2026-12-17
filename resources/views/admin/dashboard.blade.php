@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-3xl font-bold tracking-tight">Dashboard</h1>
    <p class="mt-1 text-sm text-neutral-500">Ringkasan penjualan toko.</p>

    <div class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-3">
        <div class="border border-neutral-950/10 bg-white p-6">
            <p class="font-mono text-[11px] font-bold uppercase tracking-widest text-neutral-400">Pendapatan (paid)</p>
            <p class="mt-2 font-mono text-2xl font-bold">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</p>
        </div>
        <div class="border border-neutral-950/10 bg-white p-6">
            <p class="font-mono text-[11px] font-bold uppercase tracking-widest text-neutral-400">Total Pesanan</p>
            <p class="mt-2 font-mono text-2xl font-bold">{{ $stats['orders'] }}</p>
        </div>
        <div class="border border-neutral-950/10 bg-white p-6">
            <p class="font-mono text-[11px] font-bold uppercase tracking-widest text-neutral-400">Menunggu Pembayaran</p>
            <p class="mt-2 font-mono text-2xl font-bold">{{ $stats['pending'] }}</p>
        </div>
        <div class="border border-neutral-950/10 bg-white p-6">
            <p class="font-mono text-[11px] font-bold uppercase tracking-widest text-neutral-400">Total Produk</p>
            <p class="mt-2 font-mono text-2xl font-bold">{{ $stats['products'] }}</p>
        </div>
        <div class="border border-neutral-950/10 bg-white p-6">
            <p class="font-mono text-[11px] font-bold uppercase tracking-widest text-neutral-400">Stok Menipis (1–5)</p>
            <p class="mt-2 font-mono text-2xl font-bold">{{ $stats['low_stock'] }}</p>
        </div>
        <div class="border border-neutral-950/10 bg-white p-6">
            <p class="font-mono text-[11px] font-bold uppercase tracking-widest text-neutral-400">Stok Habis</p>
            <p class="mt-2 font-mono text-2xl font-bold">{{ $stats['out_of_stock'] }}</p>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="border border-neutral-950/10 bg-white p-6">
            <h2 class="font-mono text-xs font-bold uppercase tracking-[0.3em] text-neutral-500">Penjualan 7 Hari Terakhir</h2>
            <div class="mt-6 flex h-40 items-end gap-3">
                @foreach ($days as $day)
                    <div class="flex flex-1 flex-col items-center gap-2">
                        <div class="flex h-32 w-full items-end">
                            <div class="w-full bg-neutral-950" style="height: {{ max(round($day['revenue'] / $maxRevenue * 100), 2) }}%"></div>
                        </div>
                        <span class="text-[11px] font-bold uppercase text-neutral-400">{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>
            <p class="mt-4 text-xs text-neutral-400">Tertinggi Rp {{ number_format($maxRevenue, 0, ',', '.') }} (skala bar)</p>
        </section>

        <section class="border border-neutral-950/10 bg-white p-6">
            <h2 class="font-mono text-xs font-bold uppercase tracking-[0.3em] text-neutral-500">Produk Terlaris</h2>
            @if ($topProducts->isEmpty())
                <p class="mt-6 text-sm text-neutral-400">Belum ada penjualan.</p>
            @else
                <ul class="mt-4 divide-y divide-neutral-950/10">
                    @foreach ($topProducts as $top)
                        <li class="flex items-center justify-between gap-4 py-3 text-sm">
                            <span class="flex-1">{{ $top->product_name }}</span>
                            <span class="text-neutral-400">{{ $top->quantity }} pcs</span>
                            <span class="font-mono font-bold">Rp {{ number_format($top->sales, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    <section class="mt-8 border border-neutral-950/10 bg-white p-6">
        <div class="flex items-center justify-between">
            <h2 class="font-mono text-xs font-bold uppercase tracking-[0.3em] text-neutral-500">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium hover:underline">Lihat semua →</a>
        </div>
        @if ($recentOrders->isEmpty())
            <p class="mt-6 text-sm text-neutral-400">Belum ada pesanan.</p>
        @else
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-neutral-950/10 text-xs font-bold uppercase tracking-wider text-neutral-400">
                            <th class="py-2 pr-4">No. Pesanan</th>
                            <th class="py-2 pr-4">Pelanggan</th>
                            <th class="py-2 pr-4">Total</th>
                            <th class="py-2 pr-4">Status</th>
                            <th class="py-2">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentOrders as $order)
                            <tr class="border-b border-neutral-950/5">
                                <td class="py-3 pr-4 font-mono font-bold"><a href="{{ route('admin.orders.show', $order) }}" class="hover:underline">{{ $order->order_number }}</a></td>
                                <td class="py-3 pr-4">{{ $order->customer_name }}</td>
                                <td class="py-3 pr-4 font-mono">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td class="py-3 pr-4"><x-order-status :status="$order->status" /></td>
                                <td class="py-3 text-neutral-500">{{ $order->created_at->format('d M Y, H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
