<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_variant_id')
                ->constrained('product_variants')
                ->cascadeOnDelete();

            $table->foreignId('store_id')
                ->nullable()
                ->constrained('stores')
                ->nullOnDelete();

            $table->foreignId('warehouse_id')
                ->nullable()
                ->constrained('warehouses')
                ->nullOnDelete();

            $table->integer('quantity')->default(0);
            $table->integer('reserved_quantity')->default(0);

            $table->integer('minimum_stock')->default(10);
            $table->integer('maximum_stock')->nullable();

            $table->timestamps();

            $table->unique([
                'product_variant_id',
                'store_id',
                'warehouse_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory');
    }
};