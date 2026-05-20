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
    // Tabla principal de Ventas
    Schema::create('sales', function (Blueprint $table) {
        $table->id();
        // Relación con clientes (foreign key)
        $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
        $table->decimal('total', 10, 2)->default(0.00);
        $table->timestamps();
    });

    // Tabla de Detalle de Ventas
    Schema::create('sale_details', function (Blueprint $table) {
        $table->id();
        $table->foreignId('sale_id')->constrained('sales')->onDelete('cascade');
        // Relación con tus productos/repuestos
        $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
        $table->integer('quantity');
        $table->decimal('price', 10, 2); // Precio de venta en ese instante
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_and_sale_details_tables');
    }
};
