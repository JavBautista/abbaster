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
        Schema::create('percentages_affiliate_commissions', function (Blueprint $table) {
            $table->id();
            $table->string('description')->nullable();
            $table->integer('minimum_range')->default(0);
            $table->integer('middle_range')->default(0);
            $table->integer('maximum_range')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('percentages_affiliate_commissions');
    }
};