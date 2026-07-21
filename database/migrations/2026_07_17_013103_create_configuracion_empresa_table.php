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
        Schema::create('configuracion_empresa', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_empresa', 150)->default('Inkallay');
            $table->string('ruc', 11)->nullable();
            $table->string('razon_social', 200)->nullable();
            $table->text('direccion')->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('celular', 20)->nullable();
            $table->string('whatsapp', 20)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('facebook')->nullable();
            $table->string('instagram')->nullable();
            $table->string('tiktok')->nullable();
            $table->string('youtube')->nullable();
            $table->string('website')->nullable();
            $table->string('horario_atencion')->nullable();
            $table->string('dias_atencion')->nullable();
            $table->string('logo')->nullable()->comment('Ruta del logo');
            $table->text('slogan')->nullable();
            $table->text('descripcion')->nullable();
            $table->string('moneda', 10)->default('PEN');
            $table->string('simbolo_moneda', 5)->default('S/.');
            $table->string('zona_horaria', 50)->default('America/Lima');
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        // Insertar configuración por defecto
        DB::table('configuracion_empresa')->insert([
            'nombre_empresa' => 'Inkallay',
            'razon_social' => 'Inkallay - Alquiler de Trajes Típicos',
            'ruc' => '20123456789',
            'direccion' => 'Av. Los Incas 123, San Juan de Lurigancho, Lima - Perú',
            'telefono' => '01-234-5678',
            'celular' => '987 654 321',
            'whatsapp' => '987654321',
            'email' => 'contacto@inkallay.com',
            'facebook' => 'https://facebook.com/inkallay',
            'instagram' => 'https://instagram.com/inkallay',
            'tiktok' => 'https://tiktok.com/@inkallay',
            'website' => 'https://www.inkallay.com',
            'horario_atencion' => '9:00 AM - 6:00 PM',
            'dias_atencion' => 'Lunes a Sábado',
            'slogan' => 'Viste la tradición peruana',
            'descripcion' => 'Especialistas en alquiler de trajes típicos de danzas folklóricas del Perú. Más de 10 años vistiendo la tradición.',
            'moneda' => 'PEN',
            'simbolo_moneda' => 'S/.',
            'zona_horaria' => 'America/Lima',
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
        Schema::dropIfExists('configuracion_empresa');
    }
};
