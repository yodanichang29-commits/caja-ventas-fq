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
                'nombre' => 'Cloro MAXI 1L',
                'precio_a' => 35,
                'precio_b' => 32,
                'precio_c' => 30,
                'precio_d' => 28,
                'favorito' => true,
            ],
            [
                'nombre' => 'Ambientador piso Lavanda 1L',
                'precio_a' => 40,
                'precio_b' => 38,
                'precio_c' => 35,
                'precio_d' => 33,
                'favorito' => true,
            ],
            [
                'nombre' => 'Jabón para ropa 1L',
                'precio_a' => 60,
                'precio_b' => 55,
                'precio_c' => 50,
                'precio_d' => 48,
                'favorito' => false,
            ],
            [
                'nombre' => 'Desmanchador fuerte 500ml',
                'precio_a' => 55,
                'precio_b' => 50,
                'precio_c' => 48,
                'precio_d' => 45,
                'favorito' => false,
            ],
        ];

        foreach ($productos as $data) {
            Producto::create($data);
        }
    }
}
