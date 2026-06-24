<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Producto::create([
            'producto' => 'Mouse Logitech',
            'descripcion' => 'Mouse inalámbrico USB',
            'unidades' => 25,
            'precio' => 350.00
        ]);

        Producto::create([
            'producto' => 'Teclado Mecánico',
            'descripcion' => 'Teclado RGB para computadora',
            'unidades' => 15,
            'precio' => 899.99
        ]);

        Producto::create([
            'producto' => 'Monitor Samsung',
            'descripcion' => 'Monitor LED de 24 pulgadas',
            'unidades' => 8,
            'precio' => 3200.00
        ]);
    }
}