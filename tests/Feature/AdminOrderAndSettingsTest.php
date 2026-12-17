<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Services\MidtransService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrderAndSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::set('admin.username', 'admin');
        Setting::set('admin.password', bcrypt('admin123'));
    }

    private function loginAsAdmin(): void
    {
        $this->post(route('admin.authenticate'), [
            'username' => 'admin',
            'password' => 'admin123',
        ]);
    }

    private function makeOrder(Product $product, int $quantity): Order
    {
        $order = Order::create([
            'order_number' => 'RUN-ADM-'.strtoupper(uniqid()),
            'customer_name' => 'Budi Santoso',
            'customer_email' => 'budi@example.com',
            'customer_phone' => '0812',
            'shipping_address' => 'Jl. A',
            'subtotal' => $product->price * $quantity,
            'shipping_fee' => 0,
            'total' => $product->price * $quantity,
            'status' => Order::STATUS_PENDING,
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit_price' => $product->price,
            'quantity' => $quantity,
            'subtotal' => $product->price * $quantity,
        ]);

        return $order;
    }

    public function test_orders_list_and_detail_are_accessible(): void
    {
        $product = Product::create([
            'name' => 'Belt Running Fit',
            'slug' => 'belt-running-fit',
            'price' => 99000,
            'stock' => 10,
            'is_active' => true,
        ]);
        $order = $this->makeOrder($product, 2);

        $this->loginAsAdmin();

        $this->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee($order->order_number);

        $this->get(route('admin.orders.show', $order))
            ->assertOk()
            ->assertSee('Belt Running Fit');
    }

    public function test_admin_can_mark_order_paid_and_stock_decrements(): void
    {
        $product = Product::create([
            'name' => 'Celana Running 3"',
            'slug' => 'celana-running-3',
            'price' => 179000,
            'stock' => 10,
            'is_active' => true,
        ]);
        $order = $this->makeOrder($product, 2);

        $this->loginAsAdmin();

        $this->patch(route('admin.orders.status', $order), ['status' => Order::STATUS_PAID])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertSame(Order::STATUS_PAID, $order->fresh()->status);
        $this->assertNotNull($order->fresh()->paid_at);
        $this->assertSame(8, $product->fresh()->stock);
    }

    public function test_midtrans_settings_are_stored_in_database_and_used(): void
    {
        config([
            'services.midtrans.server_key' => 'env-server-key',
            'services.midtrans.client_key' => 'env-client-key',
            'services.midtrans.is_production' => false,
        ]);

        $this->loginAsAdmin();

        $this->post(route('admin.settings.midtrans.update'), [
            'server_key' => 'db-server-key',
            'client_key' => 'db-client-key',
            'is_production' => '1',
        ])->assertRedirect()->assertSessionHas('status');

        $this->assertSame('db-server-key', Setting::get('midtrans.server_key'));
        $this->assertSame('db-client-key', Setting::get('midtrans.client_key'));
        $this->assertSame('1', Setting::get('midtrans.is_production'));

        $service = app(MidtransService::class);

        $this->assertSame('db-server-key', $service->serverKey());
        $this->assertSame('db-client-key', $service->clientKey());
        $this->assertTrue($service->isProduction());
        $this->assertSame('https://app.midtrans.com', $service->apiBaseUrl());
    }

    public function test_midtrans_settings_fall_back_to_config_when_unset(): void
    {
        config(['services.midtrans.server_key' => 'env-server-key']);

        $service = app(MidtransService::class);

        $this->assertSame('env-server-key', $service->serverKey());
        $this->assertFalse($service->isProduction());
    }

    public function test_admin_can_change_own_password(): void
    {
        $this->loginAsAdmin();

        $this->post(route('admin.settings.account.update'), [
            'username' => 'bos',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect();

        $this->assertSame('bos', Setting::get('admin.username'));

        $this->post(route('admin.logout'));

        $this->post(route('admin.authenticate'), [
            'username' => 'bos',
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.dashboard'));
    }
}
