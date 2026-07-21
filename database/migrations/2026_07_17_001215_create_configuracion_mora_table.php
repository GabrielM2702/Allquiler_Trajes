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
        Schema::create('configuracion_mora', function (Blueprint $table) {
            $table->id();
            $table->decimal('monto_mora_diario', 10, 2);
            $table->enum('tipo_calculo', ['FIJO', 'PORCENTAJE'])->default('FIJO');
            $table->decimal('porcentaje', 5, 2)->nullable();
            $table->integer('dias_gracia')->default(0);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        // Insertar configuración por defecto
        DB::table('configuracion_mora')->insert([
            'monto_mora_diario' => 5.00,
            'tipo_calculo' => 'FIJO',
            'porcentaje' => null,
            'dias_gracia' => 0,
            'activo' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configuracion_mora');
    }
};
