@extends('admin.layouts.app')

@section('title', 'Kategori')

@section('content')
    <h1 class="text-3xl font-bold tracking-tight">Kategori</h1>
    <p class="mt-1 text-sm text-neutral-500">Kelola kategori produk.</p>

    <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-6 flex max-w-md items-stretch">
        @csrf
        <input type="text" name="name" placeholder="Nama kategori baru..." required
               class="w-full border border-neutral-950/20 bg-white px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
        <button type="submit" class="bg-neutral-950 px-5 text-sm font-bold text-white hover:bg-neutral-700">Tambah</button>
    </form>

    <div class="mt-6 max-w-3xl overflow-x-auto border border-neutral-950/10 bg-white">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-neutral-950/10 text-xs font-bold uppercase tracking-wider text-neutral-400">
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Slug</th>
                    <th class="px-4 py-3">Produk</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr class="border-b border-neutral-950/5">
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <input type="text" name="name" value="{{ $category->name }}" required
                                       class="w-48 border border-transparent px-2 py-1 focus:border-neutral-950 focus:outline-none">
                                <button type="submit" class="text-xs font-bold uppercase tracking-wider hover:underline">Simpan</button>
                            </form>
                        </td>
                        <td class="px-4 py-3 font-mono text-neutral-500">{{ $category->slug }}</td>
                        <td class="px-4 py-3">{{ $category->products_count }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end">
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini? Produk di dalamnya akan kehilangan kategori.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-neutral-400 hover:text-neutral-950 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-12 text-center text-neutral-400">Belum ada kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
