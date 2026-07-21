<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            RegionSeeder::class,
            ProvinciaSeeder::class,
            DistritoSeeder::class,
            CategoriaSeeder::class,
            TrajeSeeder::class,
            ClienteSeeder::class,
            ConfiguracionMoraSeeder::class,
        ]);

        $this->command->info('✓ Base de datos poblada exitosamente');
        $this->command->info('');
        $this->command->info('Usuarios creados:');
        $this->command->info('  - admin@inkillay.com / admin123');
        $this->command->info('  - juan.perez@inkillay.com / vendedor123');
        $this->command->info('  - maria.lopez@inkillay.com / vendedor123');
    }
}
