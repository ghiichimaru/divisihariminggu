@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <section class="mx-auto grid max-w-6xl gap-8 px-4 py-10 sm:px-6 lg:grid-cols-2 lg:gap-12">
        @php $defaultStock = $product->sizes->isNotEmpty() ? (int) $product->sizes->first()->pivot->stock : (int) $product->stock; @endphp
        <div>
            <div class="aspect-square overflow-hidden border border-neutral-950/10 bg-neutral-100">
                <img src="{{ $product->coverImageUrl() }}" id="gallery-main" alt="{{ $product->name }}" class="h-full w-full object-cover">
            </div>
            @if ($product->images->count() > 1)
                <div class="mt-3 grid grid-cols-4 gap-2">
                    @foreach ($product->images as $image)
                        <button type="button" data-gallery="{{ $image->url }}"
                                class="aspect-square overflow-hidden border border-neutral-950/10 hover:border-neutral-950">
                            <img src="{{ $image->url }}" alt="" class="h-full w-full object-cover" loading="lazy">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="flex flex-col justify-center">
            <nav class="mb-4 text-xs text-neutral-500">
                <a href="{{ route('products.index') }}" class="hover:underline">Katalog</a>
                @if ($product->category)
                    <span class="mx-1">/</span>
                    <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:underline">{{ $product->category->name }}</a>
                @endif
            </nav>

            <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">{{ $product->name }}</h1>
            <p class="mt-3 font-mono text-2xl font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

            @if ($product->description)
                <p class="mt-6 leading-relaxed text-neutral-600">{{ $product->description }}</p>
            @endif

            @if ($product->sizes->isNotEmpty())
                <div class="mt-6">
                    <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-2 w-2 rounded-full bg-neutral-950"></span>
                            <span id="product-availability">Tersedia {{ $product->sizes->first()->pivot->stock }} pcs</span>
                        </span>
                    </div>
                    <p class="mb-2 mt-3 text-xs font-bold uppercase tracking-wider text-neutral-500">Ukuran</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($product->sizes as $index => $size)
                            <label class="cursor-pointer">
                                <input type="radio" name="size" value="{{ $size->name }}" data-stock="{{ $size->pivot->stock }}"
                                       class="peer sr-only" {{ $index === 0 ? 'checked' : '' }}>
                                <span class="block border border-neutral-950/20 px-4 py-2 text-sm font-bold uppercase peer-checked:border-neutral-950 peer-checked:bg-neutral-950 peer-checked:text-white hover:border-neutral-950">
                                    {{ $size->name }}
                                    <span class="ml-1 font-mono text-xs font-normal opacity-60">{{ $size->pivot->stock }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="mt-6 flex items-center gap-2 text-xs font-bold uppercase tracking-wider">
                    @if ($product->isInStock())
                        <span class="inline-flex items-center gap-1.5">
                            <span class="h-2 w-2 rounded-full bg-neutral-950"></span> Tersedia {{ $product->stock }} pcs
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 text-neutral-400">
                            <span class="h-2 w-2 rounded-full border border-neutral-400"></span> Stok habis
                        </span>
                    @endif
                </div>
            @endif

            <form method="POST" action="{{ route('cart.store', $product) }}" class="mt-8 space-y-4">
                @csrf

                <div class="flex items-stretch gap-3">
                    <div class="flex items-center border border-neutral-950/20">
                        <button type="button" data-qty-minus class="grid h-12 w-12 place-items-center text-xl hover:bg-neutral-100">−</button>
                        <input type="number" name="quantity" value="1" min="1" max="{{ $defaultStock }}" data-qty-input
                               class="h-12 w-16 border-x border-neutral-950/20 text-center font-mono text-sm font-bold focus:outline-none">
                        <button type="button" data-qty-plus class="grid h-12 w-12 place-items-center text-xl hover:bg-neutral-100">+</button>
                    </div>
                    <button type="submit" data-add-to-cart {{ $defaultStock > 0 ? '' : 'disabled' }}
                            class="flex-1 bg-neutral-950 px-6 py-3 text-sm font-bold uppercase tracking-wider text-white transition hover:bg-neutral-700 disabled:cursor-not-allowed disabled:opacity-30">
                        Tambah ke keranjang
                    </button>
                </div>
            </form>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
            <h2 class="mb-6 font-mono text-xs font-bold uppercase tracking-[0.3em] text-neutral-500">Juga cocok untukmu</h2>
            <div class="grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
                @foreach ($related as $relatedProduct)
                    <a href="{{ route('products.show', $relatedProduct) }}" class="group border border-neutral-950/10 transition hover:border-neutral-950">
                        <div class="aspect-square overflow-hidden bg-neutral-100">
                            <img src="{{ $relatedProduct->image }}" alt="{{ $relatedProduct->name }}"
                                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                        </div>
                        <div class="space-y-1 p-4">
                            <h3 class="text-sm font-semibold leading-snug">{{ $relatedProduct->name }}</h3>
                            <p class="font-mono text-sm font-bold">Rp {{ number_format($relatedProduct->price, 0, ',', '.') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const wrap = document.querySelector('[data-qty-minus]')?.closest('.flex');
            if (!wrap) return;
            const input = wrap.querySelector('[data-qty-input]');
            const minus = wrap.querySelector('[data-qty-minus]');
            const plus = wrap.querySelector('[data-qty-plus]');

            const clamp = (v) => Math.max(parseInt(input.min, 10), Math.min(parseInt(input.max, 10), v));
            minus.addEventListener('click', () => { input.value = clamp(parseInt(input.value, 10) - 1); });
            plus.addEventListener('click', () => { input.value = clamp(parseInt(input.value, 10) + 1); });

            const sizeInputs = document.querySelectorAll('input[name="size"]');
            if (sizeInputs.length) {
                const availability = document.getElementById('product-availability');
                const addButton = document.querySelector('[data-add-to-cart]');

                const syncSize = () => {
                    const selected = document.querySelector('input[name="size"]:checked');
                    const stock = selected ? parseInt(selected.dataset.stock, 10) : 0;
                    input.max = stock;
                    input.value = clamp(parseInt(input.value, 10));
                    if (availability) availability.textContent = 'Tersedia ' + stock + ' pcs';
                    if (addButton) addButton.disabled = stock < 1;
                };

                sizeInputs.forEach((el) => el.addEventListener('change', syncSize));
                syncSize();
            }

            const main = document.getElementById('gallery-main');
            document.querySelectorAll('[data-gallery]').forEach((thumb) => {
                thumb.addEventListener('click', () => { main.src = thumb.dataset.gallery; });
            });
        });
    </script>
@endpush
