@extends('admin.layouts.app')

@section('title', 'Pesanan')

@section('content')
    <h1 class="text-3xl font-bold tracking-tight">Pesanan</h1>

    <form method="GET" action="{{ route('admin.orders.index') }}" class="mt-6 flex flex-wrap items-center gap-3">
        <div class="flex max-w-md flex-1 items-stretch border border-neutral-950/20 bg-white">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="No. pesanan / nama / email..." class="w-full px-4 py-3 text-sm focus:outline-none">
        </div>
        <div class="flex items-stretch">
            <select name="status" class="border border-neutral-950/20 bg-white px-4 py-3 text-sm focus:outline-none">
                <option value="">Semua status</option>
                @foreach (['pending' => 'Pending', 'paid' => 'Dibayar', 'expired' => 'Kadaluarsa', 'failed' => 'Gagal'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="bg-neutral-950 px-5 py-3 text-sm font-bold text-white">Filter</button>
    </form>

    <div class="mt-6 overflow-x-auto border border-neutral-950/10 bg-white">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-neutral-950/10 text-xs font-bold uppercase tracking-wider text-neutral-400">
                    <th class="px-4 py-3">No. Pesanan</th>
                    <th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3">Item</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr class="border-b border-neutral-950/5">
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.orders.show', $order) }}" class="font-mono font-bold hover:underline">{{ $order->order_number }}</a>
                        </td>
                        <td class="px-4 py-3">
                            <span class="block">{{ $order->customer_name }}</span>
                            <span class="block text-xs text-neutral-400">{{ $order->customer_email }}</span>
                        </td>
                        <td class="px-4 py-3">{{ $order->items->sum('quantity') }} pcs</td>
                        <td class="px-4 py-3 font-mono">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="px-4 py-3"><x-order-status :status="$order->status" /></td>
                        <td class="px-4 py-3 text-neutral-500">{{ $order->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-neutral-400">Tidak ada pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $orders->links('pagination.default') }}
    </div>
@endsection
