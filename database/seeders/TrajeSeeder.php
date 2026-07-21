<?php

namespace Database\Seeders;

use App\Models\Traje;
use App\Models\Categoria;
use App\Models\Region;
use Illuminate\Database\Seeder;

class TrajeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoriaCompleto = Categoria::where('nombre', 'Traje Completo')->first();
        $categoriaPollera = Categoria::where('nombre', 'Pollera')->first();
        $categoriaBlusa = Categoria::where('nombre', 'Blusa Típica')->first();
        
        $lima = Region::where('nombre', 'Lima')->first();
        $cusco = Region::where('nombre', 'Cusco')->first();
        $puno = Region::where('nombre', 'Puno')->first();
        $arequipa = Region::where('nombre', 'Arequipa')->first();

        $trajes = [
            // Marinera Limeña
            [
                'codigo' => 'TRJ-001',
                'nombre' => 'Marinera Limeña Completa - Mujer',
                'descripcion' => 'Traje completo de Marinera Limeña femenino con blusa bordada, pollera y manto',
                'categoria_id' => $categoriaCompleto?->id,
                'region_id' => $lima?->id,
                'talla' => 'M',
                'genero' => 'FEMENINO',
                'precio_alquiler_dia' => 50.00,
                'stock_total' => 3,
                'stock_disponible' => 3,
            ],
            [
                'codigo' => 'TRJ-002',
                'nombre' => 'Marinera Limeña Completa - Hombre',
                'descripcion' => 'Traje completo de Marinera Limeña masculino con poncho y sombrero',
                'categoria_id' => $categoriaCompleto?->id,
                'region_id' => $lima?->id,
                'talla' => 'L',
                'genero' => 'MASCULINO',
                'precio_alquiler_dia' => 45.00,
                'stock_total' => 2,
                'stock_disponible' => 2,
            ],

            // Danzas de Cusco
            [
                'codigo' => 'TRJ-003',
                'nombre' => 'Qhapaq Qolla - Traje Completo',
                'descripcion' => 'Traje típico de la danza Qhapaq Qolla de Cusco',
                'categoria_id' => $categoriaCompleto?->id,
                'region_id' => $cusco?->id,
                'talla' => 'L',
                'genero' => 'MASCULINO',
                'precio_alquiler_dia' => 60.00,
                'stock_total' => 2,
                'stock_disponible' => 2,
            ],
            [
                'codigo' => 'TRJ-004',
                'nombre' => 'Inti Raymi - Ñusta',
                'descripcion' => 'Traje de Ñusta para representaciones del Inti Raymi',
                'categoria_id' => $categoriaCompleto?->id,
                'region_id' => $cusco?->id,
                'talla' => 'M',
                'genero' => 'FEMENINO',
                'precio_alquiler_dia' => 80.00,
                'stock_total' => 1,
                'stock_disponible' => 1,
            ],

            // Danzas de Puno
            [
                'codigo' => 'TRJ-005',
                'nombre' => 'Diablada Puneña - Completa',
                'descripcion' => 'Traje completo de Diablada Puneña con máscara y accesorios',
                'categoria_id' => $categoriaCompleto?->id,
                'region_id' => $puno?->id,
                'talla' => 'L',
                'genero' => 'UNISEX',
                'precio_alquiler_dia' => 100.00,
                'stock_total' => 2,
                'stock_disponible' => 2,
            ],
            [
                'codigo' => 'TRJ-006',
                'nombre' => 'Morenada - Traje Femenino',
                'descripcion' => 'Traje típico de Morenada para dama',
                'categoria_id' => $categoriaCompleto?->id,
                'region_id' => $puno?->id,
                'talla' => 'S',
                'genero' => 'FEMENINO',
                'precio_alquiler_dia' => 70.00,
                'stock_total' => 3,
                'stock_disponible' => 3,
            ],

            // Polleras sueltas
            [
                'codigo' => 'POL-001',
                'nombre' => 'Pollera Bordada - Multicolor',
                'descripcion' => 'Pollera bordada a mano con motivos florales',
                'categoria_id' => $categoriaPollera?->id,
                'region_id' => $cusco?->id,
                'talla' => 'M',
                'genero' => 'FEMENINO',
                'precio_alquiler_dia' => 25.00,
                'stock_total' => 5,
                'stock_disponible' => 5,
            ],
            [
                'codigo' => 'POL-002',
                'nombre' => 'Pollera de Marinera',
                'descripcion' => 'Pollera blanca para Marinera',
                'categoria_id' => $categoriaPollera?->id,
                'region_id' => $lima?->id,
                'talla' => 'S',
                'genero' => 'FEMENINO',
                'precio_alquiler_dia' => 20.00,
                'stock_total' => 4,
                'stock_disponible' => 4,
            ],

            // Blusas
            [
                'codigo' => 'BLU-001',
                'nombre' => 'Blusa Bordada Cusqueña',
                'descripcion' => 'Blusa típica cusqueña con bordados tradicionales',
                'categoria_id' => $categoriaBlusa?->id,
                'region_id' => $cusco?->id,
                'talla' => 'M',
                'genero' => 'FEMENINO',
                'precio_alquiler_dia' => 15.00,
                'stock_total' => 6,
                'stock_disponible' => 6,
            ],
        ];

        foreach ($trajes as $traje) {
            Traje::create($traje);
        }
    }
}
