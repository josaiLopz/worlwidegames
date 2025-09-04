<?php

namespace Database\Seeders;
use App\Models\Producto;
use App\Models\Imagen;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $producto1 = Producto::create([
            'nombre'=>'producto 1',
            'descripcion'=>'muy buen producto',
            'precio'=>100
        ]);

         $producto2 = Producto::create([
            'nombre'=>'producto 2',
            'descripcion'=>'muy buen producto',
            'precio'=>200
        ]);

         $producto3 = Producto::create([
            'nombre'=>'producto 3',
            'descripcion'=>'muy buen producto',
            'precio'=>300
        ]);

         $producto4 = Producto::create([
            'nombre'=>'producto 4',
            'descripcion'=>'muy buen producto',
            'precio'=>400
        ]);

        $producto1->imagenes()->createMany([
            [
                'ruta'=>'img/1.png',
                'descripcion'=>'imagen 1'
            ],
            [
                'ruta'=>'img/7.png',
                'descripcion'=>'imagen 2'
            ],
            [
                'ruta'=>'img/9.png',
                'descripcion'=>'imagen 3'
            ]
            ]);

        $producto2->imagenes()->createMany([
            [
                'ruta'=>'img/1.png',
                'descripcion'=>'imagen 1'
            ],
            [
                'ruta'=>'img/2.png',
                'descripcion'=>'imagen 2'
            ],
            [
                'ruta'=>'img/3.png',
                'descripcion'=>'imagen 3'
            ]
            ]);

        $producto3->imagenes()->createMany([
            [
                'ruta'=>'img/1.png',
                'descripcion'=>'imagen 1'
            ],
            [
                'ruta'=>'img/2.png',
                'descripcion'=>'imagen 2'
            ],
            [
                'ruta'=>'img/3.png',
                'descripcion'=>'imagen 3'
            ]
            ]);

        $producto4->imagenes()->createMany([
            [
                'ruta'=>'img/1.png',
                'descripcion'=>'imagen 1'
            ],
            [
                'ruta'=>'img/2.png',
                'descripcion'=>'imagen 2'
            ],
            [
                'ruta'=>'img/3.png',
                'descripcion'=>'imagen 3'
            ]
            ]); 
    }
}
