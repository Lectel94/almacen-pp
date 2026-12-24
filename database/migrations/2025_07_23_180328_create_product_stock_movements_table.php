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
        Schema::create('product_stock_movements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id'); // ID del producto
            $table->enum('movement_type', ['entrada', 'salida', 'ajuste', 'devolucion']); // Tipo de movimiento
            $table->integer('quantity'); // Cantidad Movida
            $table->text('description')->nullable(); // Descripción o motivo
            $table->timestamps(); // Fecha y hora de movimiento

            // Claves foráneas
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_stock_movements');
    }
};
