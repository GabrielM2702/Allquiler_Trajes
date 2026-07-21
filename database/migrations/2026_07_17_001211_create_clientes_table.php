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
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_completo', 255);
            $table->enum('tipo_documento', ['DNI', 'RUC', 'PASAPORTE'])->default('DNI');
            $table->string('documento', 20)->unique();
            $table->string('email', 150)->nullable();
            $table->string('telefono', 20);
            $table->text('direccion')->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->foreignId('distrito_id')->nullable()->constrained('distritos')->onDelete('set null');
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
