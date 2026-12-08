<?php

namespace App\Http\Controllers\AdminController;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $paidStatuses = ['paid', 'processing', 'shipped', 'delivered', 'completed'];

        $stats = [
            'total_buyers'   => User::where('role', 'buyer')->count(),
            'total_sellers'  => User::where('role', 'seller')->count(),
            'total_shops'    => Shop::count(),
            'total_products' => Product::count(),
            'total_orders'   => Order::count(),
            'total_revenue'  => Order::whereIn('status', $paidStatuses)->sum('total'),
        ];

        $ordersByStatus = Order::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(fn($v) => (int) $v);

        $sales30Days = Order::whereIn('status', $paidStatuses)
            ->where('created_at', '>=', now()->subDays(29)->startOfDay())
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total) as revenue'))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('revenue', 'date');

        $chartLabels = [];
        $chartData = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $chartLabels[] = now()->subDays($i)->format('d M');
            $chartData[] = (float) ($sales30Days[$date] ?? 0);
        }

        $recentOrders = Order::with('buyer:id,name,email')
            ->latest()
            ->take(5)
            ->get();

        $recentShops = Shop::with('user:id,name')
            ->withCount('products')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'ordersByStatus',
            'chartLabels',
            'chartData',
            'recentOrders',
            'recentShops'
        ));
    }
}
