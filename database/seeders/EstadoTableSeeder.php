<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Estado;


class EstadoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Estado::create([
            'nombre' => 'Aguascalientes',
        ]);
        Estado::create([
            'nombre' => 'Baja California',
        ]);
        Estado::create([
            'nombre' => 'Baja California Sur',
        ]);
        Estado::create([
            'nombre' => 'Campeche',
        ]);
        Estado::create([
            'nombre' => 'Chiapas',
        ]);
        Estado::create([
            'nombre' => 'Chihuahua',
        ]);
        Estado::create([
            'nombre' => 'Coahuila',
        ]);
        Estado::create([
            'nombre' => 'Colima',
        ]);
        Estado::create([
            'nombre' => 'Distrito Federal',
        ]);
        Estado::create([
            'nombre' => 'Durango',
        ]);
        Estado::create([
            'nombre' => 'Guanajuato',
        ]);
        Estado::create([
            'nombre' => 'Guerrero',
        ]);
        Estado::create([
            'nombre' => 'Hidalgo',
        ]);
        Estado::create([
            'nombre' => 'Jalisco',
        ]);
        Estado::create([
            'nombre' => 'México',
        ]);
        Estado::create([
            'nombre' => 'Michoacán',
        ]);
        Estado::create([
            'nombre' => 'Morelos',
        ]);
        Estado::create([
            'nombre' => 'Nayarit',
        ]);
        Estado::create([
            'nombre' => 'Nuevo León',
        ]);
        Estado::create([
            'nombre' => 'Oaxaca',
        ]);
        Estado::create([
            'nombre' => 'Puebla',
        ]);
        Estado::create([
            'nombre' => 'Querétaro',
        ]);
        Estado::create([
            'nombre' => 'Quintana Roo',
        ]);
        Estado::create([
            'nombre' => 'San Luis Potosí',
        ]);
        Estado::create([
            'nombre' => 'Sinaloa',
        ]);
        Estado::create([
            'nombre' => 'Sonora',
        ]);
        Estado::create([
            'nombre' => 'Tabasco',
        ]);
        Estado::create([
            'nombre' => 'Tamaulipas',
        ]);
        Estado::create([
            'nombre' => 'Tlaxcala',
        ]);
        Estado::create([
            'nombre' => 'Veracruz',
        ]);
        Estado::create([
            'nombre' => 'Yucatán',
        ]);
        Estado::create([
            'nombre' => 'Zacatecas',
        ]);

    }
}
