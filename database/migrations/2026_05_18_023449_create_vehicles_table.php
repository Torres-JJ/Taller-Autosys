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
    Schema::create('vehicles', function (Blueprint $table) {
        $table->id();
        $table->string('plate')->unique(); // Placa o Patente
        $table->string('brand');           // Marca (Ford, Chevrolet, etc.)
        $table->string('model');           // Modelo (Ecosport, Aveo, etc.)
        $table->integer('year');
        $table->string('color')->nullable();
        $table->string('vin')->nullable(); // Número de chasis
        
        // Relación con la tabla de clientes (Si se borra el cliente, se borran sus autos)
        $table->foreignId('customer_id')->constrained()->onDelete('cascade');
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
