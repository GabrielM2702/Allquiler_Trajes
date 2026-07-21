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
        Schema::create('mantenimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('traje_id')->constrained('trajes')->onDelete('cascade');
            $table->date('fecha_mantenimiento');
            $table->enum('tipo', ['LIMPIEZA', 'REPARACION', 'REVISION', 'OTRO']);
            $table->text('descripcion');
            $table->decimal('costo', 10, 2)->default(0);
            $table->enum('estado', ['PENDIENTE', 'EN_PROCESO', 'COMPLETADO'])->default('PENDIENTE');
            $table->date('fecha_completado')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mantenimientos');
    }
};
