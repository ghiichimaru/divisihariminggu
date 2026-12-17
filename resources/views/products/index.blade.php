@extends('layouts.app')

@section('title', 'Katalog')

@section('content')
    <section class="border-b border-neutral-950/10 bg-neutral-950 text-white">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-24">
            <p class="mb-4 font-mono text-xs font-bold uppercase tracking-[0.3em] text-neutral-400">Gear untuk setiap kilometer</p>
            <h1 class="max-w-3xl text-4xl font-bold tracking-tight sm:text-6xl">
                Lari cepat.
                <span class="block">Tampil monokrom.</span>
            </h1>
            <p class="mt-6 max-w-xl text-neutral-300">
                Jersey running, celana, kaos kaki, topi, hingga botol minum — dikurasi untuk pelari yang suka simpel.
            </p>
            <form method="GET" action="{{ route('products.index') }}" class="mt-8 flex max-w-md items-stretch border border-white/20">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk..." class="w-full bg-transparent px-4 py-3 text-sm placeholder-neutral-400 focus:outline-none">
                <button type="submit" class="bg-white px-5 text-sm font-bold text-neutral-950 hover:bg-neutral-200">Cari</button>
            </form>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('products.index') }}"
               class="border px-4 py-1.5 text-xs font-bold uppercase tracking-wider {{ ! request('category') ? 'border-neutral-950 bg-neutral-950 text-white' : 'border-neutral-950/20 text-neutral-600 hover:border-neutral-950' }}">
                Semua
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                   class="border px-4 py-1.5 text-xs font-bold uppercase tracking-wider {{ request('category') === $category->slug ? 'border-neutral-950 bg-neutral-950 text-white' : 'border-neutral-950/20 text-neutral-600 hover:border-neutral-950' }}">
                    {{ $category->name }} ({{ $category->products_count }})
                </a>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        @if ($newProducts->isNotEmpty())
            <section>
                <h2 class="font-mono text-xs font-bold tracking-[0.3em] text-neutral-500">PRODUK BARU</h2>
                <div class="mt-6 grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
                    @foreach ($newProducts as $product)
                        <a href="{{ route('products.show', $product) }}" class="group border border-neutral-950/10 transition hover:border-neutral-950">
                            <div class="aspect-square overflow-hidden bg-neutral-100">
                                <img src="{{ $product->coverImageUrl() }}" alt="{{ $product->name }}"
                                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                            </div>
                            <div class="space-y-1 p-4">
                                <h3 class="text-sm font-semibold leading-snug">{{ $product->name }}</h3>
                                <p class="font-mono text-sm font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>

            <h2 class="mb-6 mt-14 font-mono text-xs font-bold uppercase tracking-[0.3em] text-neutral-500">Semua Produk</h2>
        @endif

        @if ($products->isEmpty())
            <div class="border border-neutral-950/15 py-20 text-center text-sm text-neutral-500">
                Tidak ada produk yang cocok.
            </div>
        @else
            <div class="grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
                @foreach ($products as $product)
                    <a href="{{ route('products.show', $product) }}" class="group border border-neutral-950/10 transition hover:border-neutral-950">
                        <div class="aspect-square overflow-hidden bg-neutral-100">
                            <img src="{{ $product->coverImageUrl() }}" alt="{{ $product->name }}"
                                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                        </div>
                        <div class="space-y-1 p-4">
                            @if ($product->category)
                                <p class="font-mono text-[11px] font-bold uppercase tracking-widest text-neutral-400">{{ $product->category->name }}</p>
                            @endif
                            <h3 class="text-sm font-semibold leading-snug">{{ $product->name }}</h3>
                            <p class="font-mono text-sm font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="mt-10">
                {{ $products->links('pagination.default') }}
            </div>
        @endif
    </section>
@endsection
