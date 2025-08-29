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
        Schema::create('discount_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->tinyInteger('status')->default(0);
            $table->integer('type_code')->default(0);
            $table->string('type_discount')->nullable();
            $table->decimal('discount', 8, 2)->default(0);
            $table->integer('number_uses')->default(0);
            $table->integer('limit_uses')->default(0);
            $table->dateTime('start_date')->nullable();
            $table->dateTime('finish_date')->nullable();
            
            // Relaciones
            $table->foreignId('seller_id')->default(0);
            $table->foreignId('shop_id')->constrained()->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discount_codes');
    }
};