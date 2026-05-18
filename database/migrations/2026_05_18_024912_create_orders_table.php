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
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
        $table->foreignId('user_id')->constrained(); // Mecánico
        $table->text('description'); 
        $table->text('diagnostic')->nullable();
        $table->date('entry_date'); // <--- ¡AÑADE ESTA LÍNEA!
        $table->enum('status', ['Pendiente', 'En Reparación', 'Listo', 'Entregado'])->default('Pendiente');
        $table->decimal('total_price', 10, 2)->default(0); // <--- CAMBIA 'total' POR 'total_price'
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
