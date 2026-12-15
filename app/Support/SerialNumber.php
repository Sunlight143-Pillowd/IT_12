<?php

namespace App\Support;

use App\Models\Product;
use App\Models\ProductUnit;
use Illuminate\Support\Str;

class SerialNumber
{
    public static function generate(Product $product): string
    {
        $prefix = Str::upper(Str::slug($product->sku ?: 'CB-'.$product->id, '-'));

        do {
            $serialNumber = $prefix.'-'.Str::upper(Str::random(10));
        } while (ProductUnit::where('serial_number', $serialNumber)->exists());

        return $serialNumber;
    }
}
