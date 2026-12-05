<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('products')->update(['requires_serial' => true]);

        Schema::table('products', function (Blueprint $table): void {
            $table->boolean('requires_serial')->default(true)->change();
        });

        Schema::table('product_units', function (Blueprint $table): void {
            $table->foreignId('stock_in_item_id')->nullable()->change();
        });

        foreach (DB::table('product_units')->whereNull('serial_number')->orderBy('id')->cursor() as $unit) {
            $product = DB::table('products')->where('id', $unit->product_id)->first();
            $sku = $product?->sku ?: 'CB-'.str_pad((string) $unit->product_id, 6, '0', STR_PAD_LEFT);
            $serialNumber = $sku.'-UNIT-'.$unit->id;

            DB::table('product_units')
                ->where('id', $unit->id)
                ->update(['serial_number' => $serialNumber]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
