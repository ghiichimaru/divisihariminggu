<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private readonly Cart $cart) {}

    public function index()
    {
        return view('cart.index', [
            'items' => $this->cart->items(),
            'total' => $this->cart->total(),
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'size' => ['nullable', 'string', 'max:50'],
        ]);

        $this->cart->add($product, $validated['quantity'], $validated['size'] ?? null);

        return back()->with('status', __('Ditambahkan ke keranjang.'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0'],
            'size' => ['nullable', 'string', 'max:50'],
        ]);

        $this->cart->update($product, $validated['quantity'], $validated['size'] ?? null);

        return back();
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $this->cart->remove($product, $request->input('size'));

        return back();
    }
}
