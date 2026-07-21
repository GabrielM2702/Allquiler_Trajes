<?php

namespace Database\Seeders;

use App\Models\Region;
use App\Models\Provincia;
use Illuminate\Database\Seeder;

class ProvinciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Provincias de Lima (ejemplo)
        $lima = Region::where('nombre', 'Lima')->first();
        
        if ($lima) {
            $provinciasLima = [
                ['nombre' => 'Lima', 'descripcion' => 'Provincia de Lima'],
                ['nombre' => 'Barranca', 'descripcion' => 'Provincia de Barranca'],
                ['nombre' => 'Cajatambo', 'descripcion' => 'Provincia de Cajatambo'],
                ['nombre' => 'Canta', 'descripcion' => 'Provincia de Canta'],
                ['nombre' => 'Cañete', 'descripcion' => 'Provincia de Cañete'],
                ['nombre' => 'Huaral', 'descripcion' => 'Provincia de Huaral'],
                ['nombre' => 'Huarochirí', 'descripcion' => 'Provincia de Huarochirí'],
                ['nombre' => 'Huaura', 'descripcion' => 'Provincia de Huaura'],
                ['nombre' => 'Oyón', 'descripcion' => 'Provincia de Oyón'],
                ['nombre' => 'Yauyos', 'descripcion' => 'Provincia de Yauyos'],
            ];

            foreach ($provinciasLima as $provincia) {
                Provincia::create([
                    'region_id' => $lima->id,
                    'nombre' => $provincia['nombre'],
                    'descripcion' => $provincia['descripcion'],
                ]);
            }
        }

        // Provincias de Cusco (ejemplo)
        $cusco = Region::where('nombre', 'Cusco')->first();
        
        if ($cusco) {
            $provinciasCusco = [
                ['nombre' => 'Cusco', 'descripcion' => 'Provincia de Cusco'],
                ['nombre' => 'Acomayo', 'descripcion' => 'Provincia de Acomayo'],
                ['nombre' => 'Anta', 'descripcion' => 'Provincia de Anta'],
                ['nombre' => 'Calca', 'descripcion' => 'Provincia de Calca'],
                ['nombre' => 'Canas', 'descripcion' => 'Provincia de Canas'],
                ['nombre' => 'Canchis', 'descripcion' => 'Provincia de Canchis'],
                ['nombre' => 'Chumbivilcas', 'descripcion' => 'Provincia de Chumbivilcas'],
                ['nombre' => 'Espinar', 'descripcion' => 'Provincia de Espinar'],
                ['nombre' => 'La Convención', 'descripcion' => 'Provincia de La Convención'],
                ['nombre' => 'Paruro', 'descripcion' => 'Provincia de Paruro'],
                ['nombre' => 'Paucartambo', 'descripcion' => 'Provincia de Paucartambo'],
                ['nombre' => 'Quispicanchi', 'descripcion' => 'Provincia de Quispicanchi'],
                ['nombre' => 'Urubamba', 'descripcion' => 'Provincia de Urubamba'],
            ];

            foreach ($provinciasCusco as $provincia) {
                Provincia::create([
                    'region_id' => $cusco->id,
                    'nombre' => $provincia['nombre'],
                    'descripcion' => $provincia['descripcion'],
                ]);
            }
        }

        // Provincias de Puno (ejemplo)
        $puno = Region::where('nombre', 'Puno')->first();
        
        if ($puno) {
            $provinciasPuno = [
                ['nombre' => 'Puno', 'descripcion' => 'Provincia de Puno'],
                ['nombre' => 'Azángaro', 'descripcion' => 'Provincia de Azángaro'],
                ['nombre' => 'Carabaya', 'descripcion' => 'Provincia de Carabaya'],
                ['nombre' => 'Chucuito', 'descripcion' => 'Provincia de Chucuito'],
                ['nombre' => 'El Collao', 'descripcion' => 'Provincia de El Collao'],
                ['nombre' => 'Huancané', 'descripcion' => 'Provincia de Huancané'],
                ['nombre' => 'Lampa', 'descripcion' => 'Provincia de Lampa'],
                ['nombre' => 'Melgar', 'descripcion' => 'Provincia de Melgar'],
                ['nombre' => 'Moho', 'descripcion' => 'Provincia de Moho'],
                ['nombre' => 'San Antonio de Putina', 'descripcion' => 'Provincia de San Antonio de Putina'],
                ['nombre' => 'San Román', 'descripcion' => 'Provincia de San Román'],
                ['nombre' => 'Sandia', 'descripcion' => 'Provincia de Sandia'],
                ['nombre' => 'Yunguyo', 'descripcion' => 'Provincia de Yunguyo'],
            ];

            foreach ($provinciasPuno as $provincia) {
                Provincia::create([
                    'region_id' => $puno->id,
                    'nombre' => $provincia['nombre'],
                    'descripcion' => $provincia['descripcion'],
                ]);
            }
        }
    }
}
