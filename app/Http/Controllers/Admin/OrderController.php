<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::query()
            ->with('items')
            ->when(request('status'), function ($query, $status) {
                $query->where('status', $status);
            })
            ->when(request('q'), function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('order_number', 'like', "%{$q}%")
                        ->orWhere('customer_name', 'like', "%{$q}%")
                        ->orWhere('customer_email', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.orders.index', ['orders' => $orders]);
    }

    public function show(Order $order): View
    {
        $order->load('items.product');

        return view('admin.orders.show', ['order' => $order]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:'.implode(',', [
                Order::STATUS_PENDING,
                Order::STATUS_PAID,
                Order::STATUS_EXPIRED,
                Order::STATUS_FAILED,
            ])],
        ]);

        if ($validated['status'] === Order::STATUS_PAID && ! $order->isPaid()) {
            $order->load('items.product');

            foreach ($order->items as $item) {
                $item->product?->decreaseStock($item->quantity, $item->size_id, $item->size);
            }

            $order->forceFill(['paid_at' => $order->paid_at ?? now()])->save();
        }

        $order->forceFill(['status' => $validated['status']])->save();

        return back()->with('status', 'Status pesanan diperbarui.');
    }
}
