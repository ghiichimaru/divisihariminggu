@extends('admin.layouts.app')

@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
    <a href="{{ route('admin.products.index') }}" class="text-sm font-medium text-neutral-500 hover:underline">← Kembali ke produk</a>
    <h1 class="mt-2 text-3xl font-bold tracking-tight">{{ $product->exists ? 'Edit Produk' : 'Tambah Produk' }}</h1>

    <form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data" class="mt-8 max-w-3xl space-y-6">
        @csrf
        @if ($product->exists)
            @method('PUT')
        @endif

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label for="name" class="mb-1.5 block text-xs font-bold uppercase tracking-wider">Nama produk</label>
                <input id="name" name="name" type="text" value="{{ old('name', $product->name) }}" required
                       class="w-full border border-neutral-950/20 bg-white px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
                @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="slug" class="mb-1.5 block text-xs font-bold uppercase tracking-wider">Slug <span class="font-normal normal-case text-neutral-400">(kosongkan untuk otomatis)</span></label>
                <input id="slug" name="slug" type="text" value="{{ old('slug', $product->slug) }}"
                       class="w-full border border-neutral-950/20 bg-white px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
                @error('slug')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label for="category_id" class="mb-1.5 block text-xs font-bold uppercase tracking-wider">Kategori</label>
                <select id="category_id" name="category_id"
                        class="w-full border border-neutral-950/20 bg-white px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
                    <option value="">— Tanpa kategori —</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="price" class="mb-1.5 block text-xs font-bold uppercase tracking-wider">Harga (Rp)</label>
                <input id="price" name="price" type="number" min="0" step="1" value="{{ old('price', $product->price) }}" required
                       class="w-full border border-neutral-950/20 bg-white px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
                @error('price')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label for="stock" class="mb-1.5 block text-xs font-bold uppercase tracking-wider">
                    Stok <span class="font-normal normal-case text-neutral-400">(dipakai bila tanpa ukuran)</span>
                </label>
                <input id="stock" name="stock" type="number" min="0" step="1" value="{{ old('stock', $product->stock) }}" required
                       class="w-full border border-neutral-950/20 bg-white px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
                @error('stock')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="image" class="mb-1.5 block text-xs font-bold uppercase tracking-wider">
                    URL gambar <span class="font-normal normal-case text-neutral-400">(opsional — dipakai bila tanpa foto diunggah)</span>
                </label>
                <input id="image" name="image" type="url" value="{{ old('image', $product->image) }}"
                       placeholder="https://..."
                       class="w-full border border-neutral-950/20 bg-white px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">
                @error('image')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider">Ukuran & stok per ukuran</label>
            <p class="mb-3 text-sm text-neutral-400">Centang ukuran yang tersedia lalu isi stok tiap ukuran. Stok produk dihitung otomatis dari total semua ukuran.</p>
            @if ($sizes->isEmpty())
                <p class="text-sm text-neutral-400">
                    Belum ada ukuran. <a href="{{ route('admin.sizes.index') }}" class="underline hover:text-neutral-950">Tambahkan dulu di halaman Ukuran</a>.
                </p>
            @else
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach ($sizes as $size)
                        @php
                            $sizeIds = old('sizes', $product->sizes->pluck('id')->all());
                            $checked = in_array($size->id, $sizeIds, true);
                            $pivotStock = $product->sizes->firstWhere('id', $size->id)?->pivot->stock ?? 0;
                        @endphp
                        <div class="flex items-center gap-3 border border-neutral-950/20 bg-white px-3 py-2">
                            <label class="flex flex-1 cursor-pointer items-center gap-2 text-sm font-medium">
                                <input type="checkbox" name="sizes[]" value="{{ $size->id }}" @checked($checked)
                                       class="h-4 w-4 accent-neutral-950">
                                {{ $size->name }}
                            </label>
                            <input type="number" name="size_stock[{{ $size->id }}]" value="{{ old('size_stock.'.$size->id, $pivotStock) }}"
                                   min="0" placeholder="Stok"
                                   class="w-24 border border-neutral-950/20 bg-white px-2 py-1 text-right text-sm focus:border-neutral-950 focus:outline-none">
                        </div>
                    @endforeach
                </div>
            @endif
            @error('sizes')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            @error('size_stock.*')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider">Foto produk <span class="font-normal normal-case text-neutral-400">(bisa lebih dari satu, foto pertama jadi sampul)</span></label>
            @if ($product->exists && $product->images->isNotEmpty())
                <div class="grid grid-cols-4 gap-3 sm:grid-cols-6">
                    @foreach ($product->images as $image)
                        <label class="relative block cursor-pointer border border-neutral-950/10 hover:border-neutral-950">
                            <img src="{{ $image->url }}" alt="" class="aspect-square w-full object-cover">
                            <span class="absolute right-1 top-1 grid h-7 w-7 place-items-center border border-neutral-950/20 bg-white">
                                <input type="checkbox" name="delete_photos[]" value="{{ $image->id }}" class="h-4 w-4 accent-red-600">
                            </span>
                        </label>
                    @endforeach
                </div>
                <p class="mt-2 text-xs text-neutral-400">Centang foto untuk menghapusnya.</p>
            @endif
            <input type="file" name="photos[]" multiple accept="image/*"
                   class="mt-3 block w-full max-w-md border border-neutral-950/20 bg-white px-3 py-2 text-sm file:mr-3 file:border-0 file:bg-neutral-950 file:px-3 file:py-2 file:text-xs file:font-bold file:uppercase file:tracking-wider file:text-white hover:file:bg-neutral-700">
            @error('photos.*')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="description" class="mb-1.5 block text-xs font-bold uppercase tracking-wider">Deskripsi</label>
            <textarea id="description" name="description" rows="5"
                      class="w-full border border-neutral-950/20 bg-white px-4 py-3 text-sm focus:border-neutral-950 focus:outline-none">{{ old('description', $product->description) }}</textarea>
        </div>

        <label class="flex items-center gap-3 text-sm font-medium">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active)) class="h-4 w-4 accent-neutral-950">
            Produk aktif (tampil di katalog)
        </label>

        <div class="flex gap-3">
            <button type="submit" class="bg-neutral-950 px-8 py-3 text-sm font-bold uppercase tracking-wider text-white hover:bg-neutral-700">
                {{ $product->exists ? 'Simpan perubahan' : 'Tambahkan produk' }}
            </button>
            <a href="{{ route('admin.products.index') }}" class="border border-neutral-950/20 px-8 py-3 text-sm font-bold uppercase tracking-wider hover:border-neutral-950">Batal</a>
        </div>
    </form>
@endsection
