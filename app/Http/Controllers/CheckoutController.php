<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Cart;
use App\Services\MidtransService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function __construct(private readonly Cart $cart) {}

    public function index()
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index');
        }

        return view('checkout.index', [
            'items' => $this->cart->items(),
            'total' => $this->cart->total(),
        ]);
    }

    public function store(Request $request, MidtransService $midtrans): RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
        ]);

        $items = $this->cart->items();
        $subtotal = $this->cart->total();

        $order = DB::transaction(function () use ($validated, $items, $subtotal) {
            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'customer_name' => $validated['name'],
                'customer_email' => $validated['email'],
                'customer_phone' => $validated['phone'],
                'shipping_address' => $validated['address'],
                'subtotal' => $subtotal,
                'shipping_fee' => 0,
                'total' => $subtotal,
                'status' => Order::STATUS_PENDING,
                'expires_at' => now()->addHours(24),
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'size' => $item['size'] ?? null,
                    'size_id' => $item['size_id'] ?? null,
                    'unit_price' => $item['product']->price,
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['product']->price * $item['quantity'],
                ]);
            }

            return $order;
        });

        $this->cart->clear();

        try {
            $transaction = $midtrans->createTransaction($order);
            $order->forceFill([
                'payment_token' => $transaction['token'] ?? null,
                'payment_url' => $transaction['redirect_url'] ?? null,
            ])->save();
        } catch (\Throwable $e) {
            $order->forceFill(['status' => Order::STATUS_FAILED])->save();

            return redirect()
                ->route('checkout.index')
                ->with('error', 'Gagal menghubungi gateway pembayaran: '.$e->getMessage());
        }

        return redirect()->route('payment.show', $order);
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'RUN-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
