<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentNotificationTest extends TestCase
{
    use RefreshDatabase;

    private const SERVER_KEY = 'test-server-key';

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.midtrans.server_key' => self::SERVER_KEY]);
    }

    private function signedPayload(array $payload): array
    {
        $payload['signature_key'] = hash(
            'sha512',
            $payload['order_id'].$payload['status_code'].$payload['gross_amount'].self::SERVER_KEY,
        );

        return $payload;
    }

    public function test_settlement_marks_order_paid_and_decrements_stock(): void
    {
        $product = Product::create([
            'name' => 'Belt Running Fit',
            'slug' => 'belt-running-fit',
            'price' => 99000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $order = $this->makeOrder($product, 3);

        $payload = $this->signedPayload([
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => '297000.00',
            'transaction_status' => 'settlement',
            'payment_type' => 'bank_transfer',
            'transaction_id' => 'TRX-123',
            'settlement_time' => '2026-08-06 10:00:00',
        ]);

        $this->postJson('/payment/notification', $payload)
            ->assertOk()
            ->assertJson(['message' => 'ok']);

        $this->assertSame(Order::STATUS_PAID, $order->fresh()->status);
        $this->assertSame('TRX-123', $order->fresh()->transaction_id);
        $this->assertSame(7, $product->fresh()->stock);
    }

    public function test_capture_with_accept_fraud_marks_order_paid(): void
    {
        $product = Product::create([
            'name' => 'Singlet Race Day',
            'slug' => 'singlet-race-day',
            'price' => 199000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $order = $this->makeOrder($product, 1);

        $payload = $this->signedPayload([
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => '199000.00',
            'transaction_status' => 'capture',
            'fraud_status' => 'accept',
        ]);

        $this->postJson('/payment/notification', $payload)->assertOk();

        $this->assertSame(Order::STATUS_PAID, $order->fresh()->status);
    }

    public function test_expire_marks_order_expired(): void
    {
        $product = Product::create([
            'name' => 'Botol Soft Flask',
            'slug' => 'botol-soft-flask',
            'price' => 85000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $order = $this->makeOrder($product, 1);

        $payload = $this->signedPayload([
            'order_id' => $order->order_number,
            'status_code' => '407',
            'gross_amount' => '85000.00',
            'transaction_status' => 'expire',
        ]);

        $this->postJson('/payment/notification', $payload)->assertOk();

        $this->assertSame(Order::STATUS_EXPIRED, $order->fresh()->status);
        $this->assertSame(5, $product->fresh()->stock);
    }

    public function test_deny_marks_order_failed(): void
    {
        $product = Product::create([
            'name' => 'Topi Run Shield',
            'slug' => 'topi-run-shield',
            'price' => 129000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $order = $this->makeOrder($product, 1);

        $payload = $this->signedPayload([
            'order_id' => $order->order_number,
            'status_code' => '202',
            'gross_amount' => '129000.00',
            'transaction_status' => 'deny',
        ]);

        $this->postJson('/payment/notification', $payload)->assertOk();

        $this->assertSame(Order::STATUS_FAILED, $order->fresh()->status);
    }

    public function test_settlement_decrements_per_size_stock(): void
    {
        $l = Size::create(['name' => 'L']);

        $product = Product::create([
            'name' => 'Jersey Running Aero',
            'slug' => 'jersey-running-aero',
            'price' => 249000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $product->sizes()->attach([$l->id => ['stock' => 5]]);

        $order = Order::create([
            'order_number' => 'RUN-'.strtoupper(uniqid()),
            'customer_name' => 'Budi Santoso',
            'customer_email' => 'budi@example.com',
            'customer_phone' => '081234567890',
            'shipping_address' => 'Jl. Sudirman No. 1',
            'subtotal' => $product->price * 2,
            'shipping_fee' => 0,
            'total' => $product->price * 2,
            'status' => Order::STATUS_PENDING,
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'size' => 'L',
            'size_id' => $l->id,
            'unit_price' => $product->price,
            'quantity' => 2,
            'subtotal' => $product->price * 2,
        ]);

        $payload = $this->signedPayload([
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => ($product->price * 2).'.00',
            'transaction_status' => 'settlement',
            'payment_type' => 'bank_transfer',
            'transaction_id' => 'TRX-SIZE-1',
        ]);

        $this->postJson('/payment/notification', $payload)->assertOk();

        $this->assertSame(3, (int) $product->sizes()->whereKey($l->id)->first()->pivot->stock);
        $this->assertSame(3, $product->fresh()->stock);
    }

    public function test_settlement_decrements_by_size_name_when_size_id_missing(): void
    {
        $s = Size::create(['name' => 'XS']);

        $product = Product::create([
            'name' => 'Jersey Trail Explorer',
            'slug' => 'jersey-trail-explorer',
            'price' => 259000,
            'stock' => 4,
            'is_active' => true,
        ]);

        $product->sizes()->attach([$s->id => ['stock' => 4]]);

        $order = Order::create([
            'order_number' => 'RUN-'.strtoupper(uniqid()),
            'customer_name' => 'Budi Santoso',
            'customer_email' => 'budi@example.com',
            'customer_phone' => '081234567890',
            'shipping_address' => 'Jl. Sudirman No. 1',
            'subtotal' => $product->price * 1,
            'shipping_fee' => 0,
            'total' => $product->price * 1,
            'status' => Order::STATUS_PENDING,
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'size' => 'XS',
            'size_id' => null,
            'unit_price' => $product->price,
            'quantity' => 1,
            'subtotal' => $product->price * 1,
        ]);

        $payload = $this->signedPayload([
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => $product->price.'.00',
            'transaction_status' => 'settlement',
            'payment_type' => 'bank_transfer',
            'transaction_id' => 'TRX-SIZE-2',
        ]);

        $this->postJson('/payment/notification', $payload)->assertOk();

        $this->assertSame(3, (int) $product->sizes()->whereKey($s->id)->first()->pivot->stock);
        $this->assertSame(3, $product->fresh()->stock);
    }

    public function test_repeated_settlement_decrements_stock_once(): void
    {
        $product = Product::create([
            'name' => 'Botol Soft Flask',
            'slug' => 'botol-soft-flask',
            'price' => 85000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $order = $this->makeOrder($product, 2);

        $payload = $this->signedPayload([
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => '170000.00',
            'transaction_status' => 'settlement',
            'payment_type' => 'bank_transfer',
            'transaction_id' => 'TRX-REPEAT',
        ]);

        $this->postJson('/payment/notification', $payload)->assertOk();
        $this->postJson('/payment/notification', $payload)->assertOk();

        $this->assertSame(3, $product->fresh()->stock);
    }

    public function test_invalid_signature_is_rejected(): void
    {
        $product = Product::create([
            'name' => 'Gel Energi',
            'slug' => 'gel-energi',
            'price' => 150000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $order = $this->makeOrder($product, 1);

        $payload = [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => '150000.00',
            'transaction_status' => 'settlement',
            'signature_key' => 'invalid-signature',
        ];

        $this->postJson('/payment/notification', $payload)->assertStatus(403);

        $this->assertSame(Order::STATUS_PENDING, $order->fresh()->status);
    }

    private function makeOrder(Product $product, int $quantity): Order
    {
        $order = Order::create([
            'order_number' => 'RUN-'.strtoupper(uniqid()),
            'customer_name' => 'Budi Santoso',
            'customer_email' => 'budi@example.com',
            'customer_phone' => '081234567890',
            'shipping_address' => 'Jl. Sudirman No. 1',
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
}
