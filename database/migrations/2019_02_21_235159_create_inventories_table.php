<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->text('description')->nullable();
            $table->integer('stock')->default(0);
            $table->integer('exhibition')->default(0);
            $table->integer('defective')->default(0);
            $table->integer('lost')->default(0);
            $table->integer('sale')->default(0);
            $table->integer('total')->default(0);
            
            // Relaciones
            $table->foreignId('shop_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('warehouse_id')->default(0);
            $table->foreignId('purchase_order_id')->default(0);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};