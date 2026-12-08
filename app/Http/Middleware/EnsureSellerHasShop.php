<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureSellerHasShop
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && !Auth::user()->shop) {
            return redirect()->route('seller.shop.create')
                ->with('info', 'Silakan buat toko terlebih dahulu sebelum mengakses fitur seller.');
        }

        return $next($request);
    }
}
