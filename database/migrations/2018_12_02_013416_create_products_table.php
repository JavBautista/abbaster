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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('status')->default(1);
            $table->string('key');
            $table->string('barcode')->nullable();
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            
            // Precios
            $table->decimal('cost', 8, 2)->nullable();
            $table->decimal('cost_dollar', 8, 2)->default(0)->nullable();
            $table->decimal('retail', 8, 2)->nullable();
            $table->decimal('wholesale', 8, 2)->nullable();
            $table->decimal('shipping', 8, 2)->nullable();
            
            // Multimedia
            $table->string('image')->nullable();
            $table->string('url_video')->nullable();
            
            // SEO y Marketing
            $table->string('slug')->nullable();
            $table->string('keywords')->nullable();
            $table->integer('sales_limit_web')->nullable();
            
            // Features y destacados
            $table->tinyInteger('featured')->default(0);
            $table->integer('stars')->default(0);
            $table->tinyInteger('destacados_gral')->default(0);
            $table->integer('destacado_gral_order')->default(0);
            
            // Estadísticas
            $table->integer('number_sold')->default(0);
            
            // Ordenamiento
            $table->integer('order_by')->default(0);
            
            // Facturación
            $table->string('code_fact')->nullable();
            
            // Cursos
            $table->tinyInteger('type_course')->default(0);
            
            // Foreign Keys
            $table->foreignId('proveedor_id')->constrained('proveedores')->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};