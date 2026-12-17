<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'revenue' => Order::where('status', Order::STATUS_PAID)->sum('total'),
            'orders' => Order::count(),
            'pending' => Order::where('status', Order::STATUS_PENDING)->count(),
            'products' => Product::count(),
            'low_stock' => Product::whereBetween('stock', [1, 5])->count(),
            'out_of_stock' => Product::where('stock', 0)->count(),
        ];

        $recentOrders = Order::with('items')->latest()->take(8)->get();

        $topProducts = OrderItem::query()
            ->select('product_name', DB::raw('SUM(quantity) as quantity'), DB::raw('SUM(subtotal) as sales'))
            ->groupBy('product_name')
            ->orderByDesc('sales')
            ->take(5)
            ->get();

        $revenueByDay = Order::where('status', Order::STATUS_PAID)
            ->where('paid_at', '>=', now()->startOfDay()->subDays(6))
            ->select(DB::raw('DATE(paid_at) as day'), DB::raw('SUM(total) as revenue'))
            ->groupBy('day')
            ->pluck('revenue', 'day');

        $dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $days = collect(range(6, 0))->map(function (int $i) use ($revenueByDay, $dayNames) {
            $date = now()->subDays($i)->toDateString();

            return [
                'date' => $date,
                'label' => $dayNames[now()->subDays($i)->dayOfWeek],
                'revenue' => (int) ($revenueByDay[$date] ?? 0),
            ];
        });

        $maxRevenue = max($days->max('revenue'), 1);

        return view('admin.dashboard', compact('stats', 'recentOrders', 'topProducts', 'days', 'maxRevenue'));
    }
}
