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
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('estatus');
            $table->string('proveedor')->nullable();
            $table->string('folio_proveedor')->nullable();
            $table->decimal('precio_dolar', 8, 2)->default(0);
            $table->date('fecha_entrega_estimada')->nullable();
            $table->date('fecha_entrega_real')->nullable();
            $table->decimal('monto_total', 8, 2)->default(0);
            $table->string('documento_adjunto')->nullable();
            $table->text('observaciones')->nullable();
            $table->string('user_created');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};