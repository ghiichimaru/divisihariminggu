<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private readonly MidtransService $midtrans) {}

    public function show(Order $order): View|RedirectResponse
    {
        if ($order->isPaid()) {
            return redirect()->route('order.success', $order);
        }

        if (! $order->payment_token) {
            try {
                $transaction = $this->midtrans->createTransaction($order);
                $order->forceFill([
                    'payment_token' => $transaction['token'] ?? null,
                    'payment_url' => $transaction['redirect_url'] ?? null,
                ])->save();
            } catch (\Throwable $e) {
                return redirect()
                    ->route('checkout.index')
                    ->with('error', 'Gagal menghubungi gateway pembayaran: '.$e->getMessage());
            }
        }

        return view('payment.index', [
            'order' => $order,
            'snapToken' => $order->payment_token,
            'snapUrl' => $this->midtrans->snapBaseUrl().'/snap.js',
            'clientKey' => $this->midtrans->clientKey(),
        ]);
    }

    public function notification(Request $request): JsonResponse
    {
        $payload = $request->json()->all();

        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signature = (string) ($payload['signature_key'] ?? '');

        if (! $this->midtrans->verifySignature($orderId, $statusCode, $grossAmount, $signature)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $order = Order::where('order_number', $orderId)->first();

        if ($order === null) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $transactionStatus = (string) ($payload['transaction_status'] ?? '');
        $fraudStatus = (string) ($payload['fraud_status'] ?? '');
        $paymentType = (string) ($payload['payment_type'] ?? '');
        $transactionId = (string) ($payload['transaction_id'] ?? '');
        $settlementTime = $payload['settlement_time'] ?? null;

        DB::transaction(function () use ($order, $transactionStatus, $fraudStatus, $paymentType, $transactionId, $settlementTime) {
            if ($transactionStatus === 'capture' && $fraudStatus === 'accept') {
                $this->markPaid($order, $paymentType, $transactionId, $settlementTime);
            } elseif ($transactionStatus === 'settlement') {
                $this->markPaid($order, $paymentType, $transactionId, $settlementTime);
            } elseif (in_array($transactionStatus, ['deny', 'cancel'], true)) {
                $order->forceFill(['status' => Order::STATUS_FAILED])->save();
            } elseif ($transactionStatus === 'expire') {
                $order->forceFill(['status' => Order::STATUS_EXPIRED])->save();
            }
        });

        return response()->json(['message' => 'ok']);
    }

    public function success(Order $order): View
    {
        return view('orders.success', ['order' => $order]);
    }

    private function markPaid(Order $order, string $paymentType, string $transactionId, ?string $settlementTime): void
    {
        if ($order->isPaid()) {
            return;
        }

        $order->forceFill([
            'status' => Order::STATUS_PAID,
            'payment_type' => $paymentType ?: $order->payment_type,
            'transaction_id' => $transactionId ?: $order->transaction_id,
            'paid_at' => $settlementTime ?: now(),
        ])->save();

        $order->load('items.product');

        foreach ($order->items as $item) {
            $item->product?->decreaseStock($item->quantity, $item->size_id, $item->size);
        }
    }
}
