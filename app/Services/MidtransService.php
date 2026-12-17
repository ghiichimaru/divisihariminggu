<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class MidtransService
{
    public function isProduction(): bool
    {
        $value = $this->setting('midtrans.is_production', config('services.midtrans.is_production', false));

        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }

    public function serverKey(): string
    {
        return (string) $this->setting('midtrans.server_key', config('services.midtrans.server_key'));
    }

    public function clientKey(): string
    {
        return (string) $this->setting('midtrans.client_key', config('services.midtrans.client_key'));
    }

    public function apiBaseUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com'
            : 'https://app.sandbox.midtrans.com';
    }

    public function snapBaseUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap'
            : 'https://app.sandbox.midtrans.com/snap';
    }

    /**
     * Create a Snap transaction and return the payment token.
     *
     * @return array{token: string, redirect_url: string}
     *
     * @throws RequestException
     */
    public function createTransaction(Order $order): array
    {
        $payload = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => $order->total,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name,
                'email' => $order->customer_email,
                'phone' => $order->customer_phone,
                'billing_address' => [
                    'address' => $order->shipping_address,
                ],
            ],
            'item_details' => $order->items->map(fn ($item) => [
                'id' => (string) $item->product_id,
                'price' => $item->unit_price,
                'quantity' => $item->quantity,
                'name' => $item->size
                    ? $item->product_name.' ('.$item->size.')'
                    : $item->product_name,
            ])->values()->all(),
            'expiry' => [
                'unit' => 'hours',
                'duration' => 24,
            ],
        ];

        try {
            $response = Http::withBasicAuth($this->serverKey(), '')
                ->acceptJson()
                ->post($this->apiBaseUrl().'/snap/v1/transactions', $payload);
        } catch (ConnectionException $e) {
            throw new \RuntimeException('Tidak dapat terhubung ke Midtrans: '.$e->getMessage(), 0, $e);
        }

        if ($response->failed()) {
            throw new \RuntimeException('Midtrans mengembalikan error: '.$response->body());
        }

        return $response->json();
    }

    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $signature): bool
    {
        return hash_equals(
            hash('sha512', $orderId.$statusCode.$grossAmount.$this->serverKey()),
            $signature,
        );
    }

    private function setting(string $key, mixed $default): mixed
    {
        if (Schema::hasTable('settings')) {
            $value = Setting::get($key);

            if ($value !== null) {
                return $value;
            }
        }

        return $default;
    }
}
