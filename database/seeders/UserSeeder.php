<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Administrador',
                'email' => 'admin@inkillay.com',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Juan Pérez',
                'email' => 'juan.perez@inkillay.com',
                'password' => Hash::make('vendedor123'),
                'email_verified_at' => now(),
            ],
            [
                'name' => 'María López',
                'email' => 'maria.lopez@inkillay.com',
                'password' => Hash::make('vendedor123'),
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
