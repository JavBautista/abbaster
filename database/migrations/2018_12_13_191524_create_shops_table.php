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
        Schema::create('shops', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('status')->default(1);
            $table->string('name');
            $table->text('description');
            $table->string('image')->nullable();
            
            // Banner promocional
            $table->string('promotional_banner_image')->nullable();
            $table->boolean('promotional_banner_show')->default(0);
            
            // Logo y branding
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            $table->string('slogan')->nullable();
            
            // SEO y URL
            $table->string('slug')->nullable()->unique();
            
            // Configuraciones
            $table->boolean('dynamic')->default(0);
            $table->boolean('show_main_nav')->default(1);
            
            // Información de contacto
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('web')->nullable();
            $table->string('location')->nullable();
            
            // Redes sociales
            $table->string('facebook')->nullable();
            $table->string('twitter')->nullable();
            $table->string('instagram')->nullable();
            $table->string('pinterest')->nullable();
            $table->string('video_channel')->nullable();
            $table->boolean('whatsapp')->default(0);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shops');
    }
};