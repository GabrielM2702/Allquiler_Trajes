<?php

namespace Database\Seeders;

use App\Models\ConfiguracionMora;
use Illuminate\Database\Seeder;

class ConfiguracionMoraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ConfiguracionMora::create([
            'monto_mora_diario' => 10.00,
            'tipo_calculo' => 'FIJO',
            'porcentaje' => 5.00,
            'dias_gracia' => 1,
            'activo' => true,
        ]);

        $this->command->info('✓ Configuración de mora creada exitosamente');
    }
}
