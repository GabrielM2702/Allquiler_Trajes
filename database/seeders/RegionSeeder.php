<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regiones = [
            ['nombre' => 'Amazonas', 'descripcion' => 'Región Amazonas'],
            ['nombre' => 'Áncash', 'descripcion' => 'Región Áncash'],
            ['nombre' => 'Apurímac', 'descripcion' => 'Región Apurímac'],
            ['nombre' => 'Arequipa', 'descripcion' => 'Región Arequipa'],
            ['nombre' => 'Ayacucho', 'descripcion' => 'Región Ayacucho'],
            ['nombre' => 'Cajamarca', 'descripcion' => 'Región Cajamarca'],
            ['nombre' => 'Callao', 'descripcion' => 'Provincia Constitucional del Callao'],
            ['nombre' => 'Cusco', 'descripcion' => 'Región Cusco'],
            ['nombre' => 'Huancavelica', 'descripcion' => 'Región Huancavelica'],
            ['nombre' => 'Huánuco', 'descripcion' => 'Región Huánuco'],
            ['nombre' => 'Ica', 'descripcion' => 'Región Ica'],
            ['nombre' => 'Junín', 'descripcion' => 'Región Junín'],
            ['nombre' => 'La Libertad', 'descripcion' => 'Región La Libertad'],
            ['nombre' => 'Lambayeque', 'descripcion' => 'Región Lambayeque'],
            ['nombre' => 'Lima', 'descripcion' => 'Región Lima'],
            ['nombre' => 'Loreto', 'descripcion' => 'Región Loreto'],
            ['nombre' => 'Madre de Dios', 'descripcion' => 'Región Madre de Dios'],
            ['nombre' => 'Moquegua', 'descripcion' => 'Región Moquegua'],
            ['nombre' => 'Pasco', 'descripcion' => 'Región Pasco'],
            ['nombre' => 'Piura', 'descripcion' => 'Región Piura'],
            ['nombre' => 'Puno', 'descripcion' => 'Región Puno'],
            ['nombre' => 'San Martín', 'descripcion' => 'Región San Martín'],
            ['nombre' => 'Tacna', 'descripcion' => 'Región Tacna'],
            ['nombre' => 'Tumbes', 'descripcion' => 'Región Tumbes'],
            ['nombre' => 'Ucayali', 'descripcion' => 'Región Ucayali'],
        ];

        foreach ($regiones as $region) {
            Region::create($region);
        }
    }
}
