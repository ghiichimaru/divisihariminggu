@extends('admin.layouts.app')

@section('title', 'Produk')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">Produk</h1>
            <p class="mt-1 text-sm text-neutral-500">{{ $products->total() }} produk di katalog.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="inline-block bg-neutral-950 px-6 py-3 text-sm font-bold uppercase tracking-wider text-white hover:bg-neutral-700">
            + Tambah produk
        </a>
    </div>

    <form method="GET" action="{{ route('admin.products.index') }}" class="mt-6 flex max-w-md items-stretch border border-neutral-950/20 bg-white">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk..." class="w-full px-4 py-3 text-sm focus:outline-none">
        <button type="submit" class="bg-neutral-950 px-5 text-sm font-bold text-white">Cari</button>
    </form>

    <div class="mt-6 overflow-x-auto border border-neutral-950/10 bg-white">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-neutral-950/10 text-xs font-bold uppercase tracking-wider text-neutral-400">
                    <th class="px-4 py-3">Produk</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Ukuran</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3">Stok</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr class="border-b border-neutral-950/5">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                @if ($product->coverImageUrl())
                                    <img src="{{ $product->coverImageUrl() }}" alt="" class="h-10 w-10 object-cover">
                                @endif
                                <span class="font-semibold">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-neutral-600">{{ $product->category?->name ?? '—' }}</td>
                        <td class="px-4 py-3">
                            @if ($product->sizes->isNotEmpty())
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($product->sizes as $size)
                                        <span class="border border-neutral-950/20 px-1.5 py-0.5 text-xs">{{ $size->name }}</span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-neutral-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-mono">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            @if ($product->stock === 0)
                                <span class="font-bold text-neutral-400">{{ $product->stock }}</span>
                            @elseif ($product->stock <= 5)
                                <span class="font-bold">{{ $product->stock }}</span>
                            @else
                                {{ $product->stock }}
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-block px-2.5 py-1 text-xs font-bold uppercase tracking-wider {{ $product->is_active ? 'bg-neutral-950 text-white' : 'bg-neutral-100 text-neutral-500' }}">
                                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('admin.products.edit', $product) }}" class="font-medium hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-neutral-400 hover:text-neutral-950 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-neutral-400">Tidak ada produk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $products->links('pagination.default') }}
    </div>
@endsection
