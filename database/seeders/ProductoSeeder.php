<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            [
                'nombre' => 'Pollo a la brasa con arroz',
                'precio' => 27,
                'descripcion' => 'Pollo a la brasa acompañado de arroz.',
                'imagen' => 'brasa-arroz.jpeg',
            ],
            [
                'nombre' => 'Pollo a la brasa con fideo',
                'precio' => 27,
                'descripcion' => 'Pollo a la brasa acompañado de fideo.',
                'imagen' => 'brasa-fideo.jpeg',
            ],
            [
                'nombre' => 'Pollo a la brasa mixto',
                'precio' => 35,
                'descripcion' => 'Pollo a la brasa con acompañamiento mixto.',
                'imagen' => 'brasa-mixto.jpeg',
            ],
            [
                'nombre' => 'Pollo broaster con arroz',
                'precio' => 20,
                'descripcion' => 'Pollo broaster acompañado de arroz.',
                'imagen' => 'broaster-arroz.jpg',
            ],
            [
                'nombre' => 'Pollo broaster con fideo',
                'precio' => 20,
                'descripcion' => 'Pollo broaster acompañado de fideo.',
                'imagen' => 'broaster-fideo.jpg',
            ],
            [
                'nombre' => 'Pollo broaster mixto',
                'precio' => 27,
                'descripcion' => 'Pollo broaster con acompañamiento mixto.',
                'imagen' => 'broaster-mixto.jpg',
            ],
            [
                'nombre' => 'Almuerzo',
                'precio' => 15,
                'descripcion' => 'Una sopita y un segundo a elección.',
                'imagen' => null,
            ],
        ];

        foreach ($productos as $producto) {
            Producto::firstOrCreate(
                ['nombre' => $producto['nombre']],
                $producto
            );
        }
    }
}