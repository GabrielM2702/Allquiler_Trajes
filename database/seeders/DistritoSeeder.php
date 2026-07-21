<?php

namespace Database\Seeders;

use App\Models\Provincia;
use App\Models\Distrito;
use Illuminate\Database\Seeder;

class DistritoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Distritos de Lima Metropolitana
        $lima = Provincia::where('nombre', 'Lima')->first();
        
        if ($lima) {
            $distritosLima = [
                'Lima', 'Ate', 'Barranco', 'Breña', 'Carabayllo', 'Chaclacayo',
                'Chorrillos', 'Cieneguilla', 'Comas', 'El Agustino', 'Independencia',
                'Jesús María', 'La Molina', 'La Victoria', 'Lince', 'Los Olivos',
                'Lurigancho', 'Lurín', 'Magdalena del Mar', 'Miraflores', 'Pachacámac',
                'Pucusana', 'Pueblo Libre', 'Puente Piedra', 'Punta Hermosa',
                'Punta Negra', 'Rímac', 'San Bartolo', 'San Borja', 'San Isidro',
                'San Juan de Lurigancho', 'San Juan de Miraflores', 'San Luis',
                'San Martín de Porres', 'San Miguel', 'Santa Anita', 'Santa María del Mar',
                'Santa Rosa', 'Santiago de Surco', 'Surquillo', 'Villa El Salvador',
                'Villa María del Triunfo',
            ];

            foreach ($distritosLima as $distrito) {
                Distrito::create([
                    'provincia_id' => $lima->id,
                    'nombre' => $distrito,
                    'descripcion' => "Distrito de {$distrito}",
                ]);
            }
        }

        // Distritos de Cusco (capital)
        $cusco = Provincia::where('nombre', 'Cusco')->first();
        
        if ($cusco) {
            $distritosCusco = [
                'Cusco', 'Ccorca', 'Poroy', 'San Jerónimo', 'San Sebastián',
                'Santiago', 'Saylla', 'Wanchaq',
            ];

            foreach ($distritosCusco as $distrito) {
                Distrito::create([
                    'provincia_id' => $cusco->id,
                    'nombre' => $distrito,
                    'descripcion' => "Distrito de {$distrito}",
                ]);
            }
        }
    }
}
