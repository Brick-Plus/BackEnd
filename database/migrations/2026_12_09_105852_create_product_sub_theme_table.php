<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sous-thèmes d'un produit ("products_subthemes" du schéma).
     */
    public function up(): void
    {
        Schema::create('product_sub_theme', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sub_theme_id')->constrained()->cascadeOnDelete();

            $table->primary(['product_id', 'sub_theme_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_sub_theme');
    }
};
