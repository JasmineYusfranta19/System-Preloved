<?php

namespace App\Http\Controllers\AdminController;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Shop;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Shop::with('user:id,name,email')->withCount('products');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $shops = $query->latest()->paginate(12)->withQueryString();

        return view('admin.shops.index', compact('shops'));
    }

    public function show(Shop $shop)
    {
        $shop->load('user:id,name,email,phone');
        $products = $shop->products()->with(['category', 'primaryImage'])->latest()->paginate(10);

        $paidStatuses = ['paid', 'processing', 'shipped', 'delivered', 'completed'];
        $totalOrders = OrderItem::where('shop_id', $shop->id)->distinct('order_id')->count('order_id');
        $totalRevenue = OrderItem::where('shop_id', $shop->id)
            ->whereHas('order', fn($q) => $q->whereIn('status', $paidStatuses))
            ->sum('subtotal');

        return view('admin.shops.show', compact('shop', 'products', 'totalOrders', 'totalRevenue'));
    }

    public function toggleStatus(Shop $shop)
    {
        $newStatus = $shop->status === 'active' ? 'inactive' : 'active';
        $shop->update(['status' => $newStatus]);

        return back()->with('success', "Status toko {$shop->name} diubah menjadi {$newStatus}.");
    }
}
