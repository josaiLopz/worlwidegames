<?php

namespace Database\Seeders;
use App\Models\CodigoPromocional;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CodigoPromocionalTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        CodigoPromocional::create([
            'codigo' => '123456',
            'descuento' => 10,
            'fecha_ini' => '2023-08-06',
            'fecha_fin' => '2023-08-07',
        ]);
        CodigoPromocional::create([
            'codigo' => '123457',
            'descuento' => '20',
            'fecha_ini' => '2023-08-06',
            'fecha_fin' => '2023-08-07',
        ]);
        
    }
}
