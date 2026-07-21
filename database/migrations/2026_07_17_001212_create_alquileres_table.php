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
        Schema::create('alquileres', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 50)->unique();
            $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->date('fecha_alquiler');
            $table->date('fecha_limite_devolucion');
            $table->date('fecha_devolucion_real')->nullable();
            $table->integer('dias_alquiler');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('descuento', 10, 2)->default(0);
            $table->decimal('mora', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->enum('estado', ['PENDIENTE', 'ACTIVO', 'DEVUELTO', 'DEVUELTO_CON_MORA', 'CANCELADO'])->default('PENDIENTE');
            $table->decimal('garantia', 10, 2)->default(0);
            $table->boolean('garantia_devuelta')->default(false);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alquileres');
    }
};
