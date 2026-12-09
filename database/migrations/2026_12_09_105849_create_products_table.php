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
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->foreignId('theme_id')->constrained();
            $table->foreignId('category_id')->constrained();
            $table->unsignedInteger('nb_pieces')->nullable();
            $table->unsignedInteger('nb_figurines')->nullable();
            $table->string('lego_reference')->nullable();
            $table->float('weight')->nullable();
            $table->json('pictures')->nullable(); // tableau de chemins ou URLs des images
            $table->string('state'); // (liste d'état)
            $table->unsignedInteger('stock')->default(0);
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
