<?php

namespace Database\Seeders;
use App\Models\Envio;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EnvioTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Envio::create([
            'transportista' => 'DHL',
            'precio' =>130,
            'servicio' => 'Express',
        ]);
        
    }
}
