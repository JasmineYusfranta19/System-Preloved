<?php

namespace App\Services;

use App\Models\Address;
use App\Models\Shop;

class ShippingService
{
    /**
     * Hitung ongkir dan estimasi tiba untuk satu toko berdasarkan alamat tujuan.
     */
    public function calculateForShop(?Shop $shop, ?Address $address): array
    {
        $rates = config('shipping.rates');

        if (!$shop || !$address) {
            return $rates['different_province'];
        }

        $shopCity = strtolower(trim((string) $shop->city));
        $addrCity = strtolower(trim((string) $address->city));
        $shopProv = strtolower(trim((string) $shop->province));
        $addrProv = strtolower(trim((string) $address->province));

        if ($shopCity !== '' && $addrCity !== '' && $shopCity === $addrCity) {
            return $rates['same_city'];
        }

        if ($shopProv !== '' && $addrProv !== '' && $shopProv === $addrProv) {
            return $rates['same_province'];
        }

        return $rates['different_province'];
    }
}
