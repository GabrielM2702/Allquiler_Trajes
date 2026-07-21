<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = [
            [
                'nombre' => 'Traje Completo',
                'descripcion' => 'Traje completo de danza folklórica peruana'
            ],
            [
                'nombre' => 'Vestido de Danza',
                'descripcion' => 'Vestidos típicos para danzas tradicionales'
            ],
            [
                'nombre' => 'Pollera',
                'descripcion' => 'Polleras típicas de diversas regiones'
            ],
            [
                'nombre' => 'Blusa Típica',
                'descripcion' => 'Blusas tradicionales bordadas'
            ],
            [
                'nombre' => 'Manto',
                'descripcion' => 'Mantos y chales típicos'
            ],
            [
                'nombre' => 'Sombrero',
                'descripcion' => 'Sombreros típicos de diversas danzas'
            ],
            [
                'nombre' => 'Montera',
                'descripcion' => 'Monteras típicas andinas'
            ],
            [
                'nombre' => 'Calzado Típico',
                'descripcion' => 'Calzado tradicional de danzas'
            ],
            [
                'nombre' => 'Accesorios',
                'descripcion' => 'Accesorios complementarios (aretes, collares, pulseras)'
            ],
            [
                'nombre' => 'Instrumentos',
                'descripcion' => 'Instrumentos musicales tradicionales'
            ],
            [
                'nombre' => 'Máscaras',
                'descripcion' => 'Máscaras ceremoniales y de danza'
            ],
            [
                'nombre' => 'Ponchos',
                'descripcion' => 'Ponchos típicos de diferentes regiones'
            ],
        ];

        foreach ($categorias as $categoria) {
            Categoria::create($categoria);
        }
    }
}
