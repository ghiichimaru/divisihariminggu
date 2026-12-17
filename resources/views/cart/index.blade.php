@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
    <section class="mx-auto max-w-4xl px-4 py-10 sm:px-6">
        <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Keranjang</h1>

        @if ($items->isEmpty())
            <div class="mt-10 border border-neutral-950/15 py-20 text-center">
                <p class="text-sm text-neutral-500">Keranjang masih kosong.</p>
                <a href="{{ route('products.index') }}" class="mt-4 inline-block bg-neutral-950 px-6 py-3 text-sm font-bold uppercase tracking-wider text-white hover:bg-neutral-700">
                    Lihat katalog
                </a>
            </div>
        @else
            <div class="mt-10 divide-y divide-neutral-950/10 border-y border-neutral-950/10">
                @foreach ($items as $item)
                    @php $product = $item['product']; @endphp
                    <div class="flex gap-4 py-6 sm:gap-6">
                        <a href="{{ route('products.show', $product) }}" class="block h-24 w-24 shrink-0 overflow-hidden border border-neutral-950/10 bg-neutral-100 sm:h-28 sm:w-28">
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                        </a>
                        <div class="flex flex-1 flex-col justify-between">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h2 class="font-semibold">{{ $product->name }}</h2>
                                    @if ($item['size'])
                                        <p class="mt-0.5 text-xs font-bold uppercase tracking-wider text-neutral-500">Ukuran {{ $item['size'] }}</p>
                                    @endif
                                    <p class="mt-1 font-mono text-sm font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                </div>
                                <form method="POST" action="{{ route('cart.destroy', $product) }}">
                                    @csrf
                                    @method('DELETE')
                                    @if ($item['size'])
                                        <input type="hidden" name="size" value="{{ $item['size'] }}">
                                    @endif
                                    <button type="submit" class="text-xs font-medium text-neutral-400 hover:text-neutral-950 hover:underline">Hapus</button>
                                </form>
                            </div>
                            <form method="POST" action="{{ route('cart.update', $product) }}" class="mt-4 flex items-center gap-3">
                                @csrf
                                @method('PATCH')
                                    @if ($item['size'])
                                        <input type="hidden" name="size" value="{{ $item['size'] }}">
                                    @endif
                                    @php $maxQty = $item['size'] ? $product->stockForSizeName($item['size']) : $product->stock; @endphp
                                    <div class="flex items-center border border-neutral-950/20">
                                        <button type="button" data-qty-minus class="grid h-9 w-9 place-items-center hover:bg-neutral-100">−</button>
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="0" max="{{ $maxQty }}"
                                               data-qty-input class="h-9 w-14 border-x border-neutral-950/20 text-center font-mono text-sm font-bold focus:outline-none">
                                        <button type="button" data-qty-plus class="grid h-9 w-9 place-items-center hover:bg-neutral-100">+</button>
                                    </div>
                                    <button type="submit" class="text-xs font-bold uppercase tracking-wider hover:underline">Update</button>
                                    <p class="text-xs text-neutral-400">Sisa stok: {{ $maxQty }}</p>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 flex flex-col items-start gap-6 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-neutral-500">Subtotal <span class="ml-2 font-mono text-2xl font-bold text-neutral-950">Rp {{ number_format($total, 0, ',', '.') }}</span></p>
                <div class="flex gap-3">
                    <a href="{{ route('products.index') }}" class="border border-neutral-950/20 px-6 py-3 text-sm font-bold uppercase tracking-wider hover:border-neutral-950">Lanjut belanja</a>
                    <a href="{{ route('checkout.index') }}" class="bg-neutral-950 px-6 py-3 text-sm font-bold uppercase tracking-wider text-white hover:bg-neutral-700">Checkout</a>
                </div>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-qty-minus]').forEach((btn) => {
                const wrap = btn.closest('.flex');
                const input = wrap.querySelector('[data-qty-input]');
                const max = parseInt(input.max, 10);
                const update = (v) => { input.value = Math.max(0, Math.min(max, v)); };
                btn.addEventListener('click', () => update(parseInt(input.value, 10) - 1));
                wrap.querySelector('[data-qty-plus]').addEventListener('click', () => update(parseInt(input.value, 10) + 1));
            });
        });
    </script>
@endpush
