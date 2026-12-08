<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderShopShipping;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Address;
use App\Services\ShippingService;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    // Checkout dari keranjang
    public function index(ShippingService $shippingService)
    {
        $carts = Auth::user()->carts()
            ->with(['product.primaryImage', 'product.shop'])
            ->get()
            ->filter(fn($c) => $c->product && $c->product->status === 'active')
            ->values();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang kamu kosong.');
        }

        $addresses = Auth::user()->addresses()->orderByDesc('is_default')->get();
        $defaultAddress = $addresses->firstWhere('is_default', true) ?? $addresses->first();

        $groupedCarts = $carts->groupBy(fn($c) => $c->product->shop_id)->map(function ($items) use ($shippingService, $defaultAddress) {
            $shop = $items->first()->product->shop;
            $shopSubtotal = $items->sum(fn($c) => $c->product->price * $c->quantity);
            $shippingInfo = $shippingService->calculateForShop($shop, $defaultAddress);

            return [
                'shop' => $shop,
                'items' => $items,
                'subtotal' => $shopSubtotal,
                'shipping_cost' => $shippingInfo['cost'],
                'estimated_days' => $shippingInfo['label'],
            ];
        });

        $subtotal = $groupedCarts->sum('subtotal');
        $shipping = $groupedCarts->sum('shipping_cost');
        $total    = $subtotal + $shipping;

        return view('buyer.checkout', compact('carts', 'groupedCarts', 'addresses', 'defaultAddress', 'subtotal', 'shipping', 'total'));
    }

    // Proses checkout
    public function process(Request $request, ShippingService $shippingService)
    {
        $request->validate([
            'address_id' => 'required|exists:addresses,id',
        ]);

        $address = Address::where('id', $request->address_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $address = Address::where('id', $request->address_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $carts = Auth::user()->carts()
            ->with('product.shop')
            ->get()
            ->filter(fn($c) => $c->product && $c->product->status === 'active')
            ->values();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong.');
        }

        DB::transaction(function () use ($carts, $address, $shippingService) {
            $groupedByShop = $carts->groupBy(fn($c) => $c->product->shop_id);
            $subtotal = $carts->sum(fn($c) => $c->product->price * $c->quantity);

            $shopShippingData = [];
            $shipping = 0;
            foreach ($groupedByShop as $shopId => $items) {
                $shop = $items->first()->product->shop;
                $info = $shippingService->calculateForShop($shop, $address);
                $shipping += $info['cost'];
                $shopShippingData[$shopId] = $info;
            }

            $total = $subtotal + $shipping;

            $order = Order::create([
                'buyer_id'      => Auth::id(),
                'address_id'    => $address->id,
                'subtotal'      => $subtotal,
                'shipping_cost' => $shipping,
                'total'         => $total,
                'status'        => 'pending',
                'expires_at'    => now()->addHours(24),
            ]);

            foreach ($shopShippingData as $shopId => $info) {
                OrderShopShipping::create([
                    'order_id'       => $order->id,
                    'shop_id'        => $shopId,
                    'shipping_cost'  => $info['cost'],
                    'estimated_days' => $info['label'],
                ]);
            }

            foreach ($carts as $cart) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $cart->product_id,
                    'shop_id'    => $cart->product->shop_id,
                    'quantity'   => $cart->quantity,
                    'price'      => $cart->product->price,
                    'subtotal'   => $cart->product->price * $cart->quantity,
                ]);

                // Kurangi stok
                $cart->product->decrement('stock', $cart->quantity);
            }

            // Buat record payment
            Payment::create([
                'order_id' => $order->id,
                'amount'   => $total,
                'status'   => 'pending',
            ]);

            // Kosongkan keranjang
            Auth::user()->carts()->delete();

            session(['last_order_id' => $order->id]);
        });

        return redirect()->route('orders.payment', session('last_order_id'))
            ->with('success', 'Pesanan berhasil dibuat! Selesaikan pembayaran.');
    }

    // Halaman pembayaran
    public function payment(Order $order)
    {
        if ($order->buyer_id !== Auth::id()) abort(403);

        // Set konfigurasi Midtrans
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;

        // Buat array payload untuk Midtrans
        $params = [
            'transaction_details' => [
                'order_id' => $order->order_number, // Pastikan ID ini unik
                'gross_amount' => $order->total,
            ],
            'customer_details' => [
                'first_name' => Auth::user()->name,
                'email' => Auth::user()->email,
            ]
        ];

        $snapToken = Snap::getSnapToken($params);

        $order->load(['items.product.primaryImage', 'payment', 'address']);

        return view('buyer.payment', compact('order', 'snapToken'));
    }

    // Halaman sukses
    public function success(Order $order)
    {
        if ($order->buyer_id !== Auth::id()) abort(403);

        // Cek status langsung ke Midtrans jika status database masih pending
        if ($order->status === 'pending') {
            Config::$serverKey = config('services.midtrans.server_key');
            Config::$isProduction = config('services.midtrans.is_production', false);
            try {
                $status = \Midtrans\Transaction::status($order->order_number);
                if (in_array($status->transaction_status, ['settlement', 'capture'])) {
                    DB::transaction(function () use ($order, $status) {
                        $order->update(['status' => 'processing']);
                        if ($order->payment) {
                            $order->payment->update([
                                'status' => 'paid',
                                'payment_method' => $status->payment_type
                            ]);
                        }
                    });
                }
            } catch (\Exception $e) {
                // Abaikan jika error / order belum dibayar di Midtrans
            }
        }

        return view('buyer.order_success', compact('order'));
    }

    // Riwayat pesanan buyer
    public function orders()
    {
        $orders = Order::where('buyer_id', Auth::id())
            ->with(['items.product.primaryImage', 'payment', 'shipment'])
            ->latest()
            ->paginate(10);

        return view('buyer.orders', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->buyer_id !== Auth::id()) {
            abort(403);
        }

        $order->load([
            'address',
            'items.product.primaryImage',
            'items.shop',
            'items.review',
            'shopShippings',
            'payment',
            'shipment',
        ]);

        return view('buyer.order_detail', compact('order'));
    }

    public function cancel(Order $order)
    {
        if ($order->buyer_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'Pesanan yang sudah dibayar/diproses tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock', $item->quantity);
                }
            }

            $order->update(['status' => 'cancelled']);
            if ($order->payment) {
                $order->payment->update(['status' => 'failed']);
            }
        });

        return back()->with('success', 'Pesanan berhasil dibatalkan dan stok produk telah dikembalikan.');
    }

    public function confirm(Order $order)
    {
        if ($order->buyer_id !== Auth::id()) {
            abort(403);
        }

        if (!in_array($order->status, ['shipped', 'delivered'])) {
            return back()->with('error', 'Pesanan belum dikirim.');
        }

        $order->update(['status' => 'completed']);
        if ($order->shipment) {
            $order->shipment->update(['status' => 'delivered', 'delivered_at' => now()]);
        }

        return back()->with('success', 'Pesanan dikonfirmasi selesai!');
    }
}