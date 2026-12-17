<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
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
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_pages_redirect_to_login_when_unauthenticated(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.products.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.orders.index'))->assertRedirect(route('admin.login'));
    }

    public function test_login_with_wrong_credentials_fails(): void
    {
        $this->post(route('admin.authenticate'), [
            'username' => 'admin',
            'password' => 'salah',
        ])->assertSessionHasErrors('username');

        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_and_view_dashboard(): void
    {
        $this->loginAsAdmin();

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard');
    }

    public function test_admin_can_logout(): void
    {
        $this->loginAsAdmin();

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));

        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_dashboard_shows_sales_stats(): void
    {
        $product = Product::create([
            'name' => 'Jersey Marathon Race',
            'slug' => 'jersey-marathon-race',
            'price' => 289000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $order = Order::create([
            'order_number' => 'RUN-DASH-0001',
            'customer_name' => 'Budi Santoso',
            'customer_email' => 'budi@example.com',
            'customer_phone' => '0812',
            'shipping_address' => 'Jl. A',
            'subtotal' => 289000,
            'shipping_fee' => 0,
            'total' => 289000,
            'status' => Order::STATUS_PAID,
            'paid_at' => now(),
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit_price' => 289000,
            'quantity' => 1,
            'subtotal' => 289000,
        ]);

        $this->loginAsAdmin();

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('289.000')
            ->assertSee('RUN-DASH-0001');
    }
}
