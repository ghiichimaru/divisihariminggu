@extends('admin.layouts.app')

@section('title', 'Ukuran')

@section('content')
    <h1 class="text-3xl font-bold tracking-tight">Ukuran</h1>
    <p class="mt-1 text-sm text-neutral-500">Kelola daftar ukuran produk (S, M, L, XL, Free Size, dsb.).</p>

    <form method="POST" action="{{ route('admin.sizes.store') }}" class="mt-6 flex max-w-md items-stretch">
        @csrf
        <input type="text" name="name" placeholder="Ukuran baru (mis. S, M, L, Free Size)..." required
               class="w-full border border-neutral-950/20 bg-white px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
        <button type="submit" class="bg-neutral-950 px-5 text-sm font-bold text-white hover:bg-neutral-700">Tambah</button>
    </form>

    <div class="mt-6 max-w-3xl overflow-x-auto border border-neutral-950/10 bg-white">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-neutral-950/10 text-xs font-bold uppercase tracking-wider text-neutral-400">
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Produk</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sizes as $size)
                    <tr class="border-b border-neutral-950/5">
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.sizes.update', $size) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <input type="text" name="name" value="{{ $size->name }}" required
                                       class="w-48 border border-transparent px-2 py-1 focus:border-neutral-950 focus:outline-none">
                                <button type="submit" class="text-xs font-bold uppercase tracking-wider hover:underline">Simpan</button>
                            </form>
                        </td>
                        <td class="px-4 py-3">{{ $size->products_count }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end">
                                <form method="POST" action="{{ route('admin.sizes.destroy', $size) }}" onsubmit="return confirm('Hapus ukuran ini? Ukuran akan dilepas dari semua produk.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-neutral-400 hover:text-neutral-950 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-12 text-center text-neutral-400">Belum ada ukuran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
