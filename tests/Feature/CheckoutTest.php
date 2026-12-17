<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.midtrans.server_key' => 'test-server-key',
            'services.midtrans.client_key' => 'test-client-key',
            'services.midtrans.is_production' => false,
        ]);
    }

    public function test_checkout_creates_order_and_stores_payment_token(): void
    {
        Http::fake([
            '*/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-123',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v1/transactions/fake',
            ]),
        ]);

        $product = Product::create([
            'name' => 'Jersey Marathon Race',
            'slug' => 'jersey-marathon-race',
            'price' => 289000,
            'stock' => 15,
            'is_active' => true,
        ]);

        $this->post("/cart/{$product->slug}", ['quantity' => 2]);

        $response = $this->post('/checkout', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'address' => 'Jl. Sudirman No. 1, Jakarta',
        ]);

        $order = Order::first();

        $this->assertNotNull($order);
        $this->assertSame(289000 * 2, $order->total);
        $this->assertSame(Order::STATUS_PENDING, $order->status);
        $this->assertSame('snap-token-123', $order->payment_token);
        $this->assertSame(2, $order->items()->first()->quantity);

        $response->assertRedirect(route('payment.show', $order));

        $this->get('/cart')->assertDontSee('Jersey Marathon Race');
    }

    public function test_checkout_requires_customer_details(): void
    {
        $product = Product::create([
            'name' => 'Jersey Marathon Race',
            'slug' => 'jersey-marathon-race',
            'price' => 289000,
            'stock' => 15,
            'is_active' => true,
        ]);

        $this->post("/cart/{$product->slug}", ['quantity' => 1]);

        $this->post('/checkout', [])
            ->assertSessionHasErrors(['name', 'email', 'phone', 'address']);
    }

    public function test_checkout_with_empty_cart_redirects(): void
    {
        $this->post('/checkout', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'address' => 'Jl. Sudirman No. 1, Jakarta',
        ])->assertRedirect(route('cart.index'));
    }

    public function test_checkout_snapshots_selected_size(): void
    {
        Http::fake([
            '*/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-789',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v1/transactions/fake',
            ]),
        ]);

        $l = Size::create(['name' => 'L']);

        $product = Product::create([
            'name' => 'Jersey Marathon Race',
            'slug' => 'jersey-marathon-race',
            'price' => 289000,
            'stock' => 15,
            'is_active' => true,
        ]);

        $product->sizes()->attach([$l->id => ['stock' => 15]]);

        $this->post("/cart/{$product->slug}", ['quantity' => 2, 'size' => 'L']);
        $this->post('/checkout', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'address' => 'Jl. Sudirman No. 1, Jakarta',
        ]);

        $order = Order::first();

        $this->assertSame('L', $order->items()->first()->size);
        $this->assertSame($l->id, $order->items()->first()->size_id);
    }

    public function test_payment_page_renders_snap(): void
    {
        $order = Order::create([
            'order_number' => 'RUN-TEST-0002',
            'customer_name' => 'Budi',
            'customer_email' => 'budi@example.com',
            'customer_phone' => '0812',
            'shipping_address' => 'Jl. A',
            'subtotal' => 100000,
            'shipping_fee' => 0,
            'total' => 100000,
            'status' => Order::STATUS_PENDING,
            'payment_token' => 'snap-token-456',
        ]);

        $this->get(route('payment.show', $order))
            ->assertOk()
            ->assertSee('snap-token-456')
            ->assertSee('app.sandbox.midtrans.com/snap/snap.js');
    }
}
