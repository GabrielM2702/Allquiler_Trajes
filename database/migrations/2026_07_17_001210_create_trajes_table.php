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
        Schema::create('trajes', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 50)->unique();
            $table->string('nombre', 150);
            $table->text('descripcion')->nullable();
            $table->foreignId('region_id')->nullable()->constrained('regiones')->onDelete('set null');
            $table->foreignId('provincia_id')->nullable()->constrained('provincias')->onDelete('set null');
            $table->foreignId('distrito_id')->nullable()->constrained('distritos')->onDelete('set null');
            $table->foreignId('categoria_id')->nullable()->constrained('categorias')->onDelete('set null');
            $table->enum('talla', ['XXS', 'XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL', 'UNICA']);
            $table->enum('genero', ['MASCULINO', 'FEMENINO', 'UNISEX']);
            $table->decimal('precio_alquiler_dia', 10, 2);
            $table->integer('stock_total')->default(1);
            $table->integer('stock_disponible')->default(1);
            $table->enum('estado', ['DISPONIBLE', 'ALQUILADO', 'MANTENIMIENTO', 'BAJA'])->default('DISPONIBLE');
            $table->string('imagen')->nullable();
            $table->text('notas')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trajes');
    }
};
