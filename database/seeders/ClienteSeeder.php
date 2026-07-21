<?php

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clientes = [
            [
                'nombre_completo' => 'María Elena García Rodríguez',
                'tipo_documento' => 'DNI',
                'documento' => '12345678',
                'email' => 'maria.garcia@example.com',
                'telefono' => '987654321',
                'direccion' => 'Av. Los Incas 123, San Juan de Lurigancho, Lima',
                'fecha_nacimiento' => Carbon::parse('1990-05-15'),
                'distrito_id' => 1, // Ajustar según tu base de datos
            ],
            [
                'nombre_completo' => 'Carlos Alberto Pérez Sánchez',
                'tipo_documento' => 'DNI',
                'documento' => '87654321',
                'email' => 'carlos.perez@example.com',
                'telefono' => '912345678',
                'direccion' => 'Jr. Libertad 456, Lima',
                'fecha_nacimiento' => Carbon::parse('1985-08-20'),
                'distrito_id' => 2,
            ],
            [
                'nombre_completo' => 'Ana Lucía Torres Vargas',
                'tipo_documento' => 'DNI',
                'documento' => '45678912',
                'email' => 'ana.torres@example.com',
                'telefono' => '956781234',
                'direccion' => 'Calle Las Flores 789, Surco, Lima',
                'fecha_nacimiento' => Carbon::parse('1992-11-03'),
                'distrito_id' => 3,
            ],
            [
                'nombre_completo' => 'Luis Fernando Huamán Quispe',
                'tipo_documento' => 'DNI',
                'documento' => '78912345',
                'email' => 'luis.huaman@example.com',
                'telefono' => '923456789',
                'direccion' => 'Av. Universitaria 321, Los Olivos, Lima',
                'fecha_nacimiento' => Carbon::parse('1988-02-28'),
                'distrito_id' => 4,
            ],
            [
                'nombre_completo' => 'Rosa María Mamani Condori',
                'tipo_documento' => 'DNI',
                'documento' => '65432198',
                'email' => 'rosa.mamani@example.com',
                'telefono' => '945678123',
                'direccion' => 'Jr. Puno 567, La Victoria, Lima',
                'fecha_nacimiento' => Carbon::parse('1995-07-12'),
                'distrito_id' => 5,
            ],
            [
                'nombre_completo' => 'Empresa Eventos SAC',
                'tipo_documento' => 'RUC',
                'documento' => '20123456789',
                'email' => 'contacto@eventossac.com',
                'telefono' => '014567890',
                'direccion' => 'Av. Arequipa 2850, Lince, Lima',
                'fecha_nacimiento' => null,
                'distrito_id' => 6,
            ],
        ];

        foreach ($clientes as $cliente) {
            Cliente::create($cliente);
        }
    }
}
