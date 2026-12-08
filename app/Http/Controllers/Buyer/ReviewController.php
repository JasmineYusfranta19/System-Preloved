<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, OrderItem $orderItem)
    {
        $order = $orderItem->order;
        if (!$order || $order->buyer_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'completed') {
            return back()->with('error', 'Ulasan hanya dapat diberikan untuk pesanan yang sudah selesai.');
        }

        if ($orderItem->review()->exists()) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk produk ini.');
        }

        $data = $request->validate([
            'comment' => 'required|string|max:1000',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('reviews', 'public');
        }

        Review::create([
            'product_id'    => $orderItem->product_id,
            'user_id'       => Auth::id(),
            'order_item_id' => $orderItem->id,
            'comment'       => $data['comment'],
            'image'         => $imagePath,
            'is_visible'    => true,
        ]);

        return back()->with('success', 'Terima kasih! Ulasan Anda berhasil dikirim.');
    }
}
