<?php

namespace Database\Seeders;
use App\Models\PlataformaPago;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlataformaPagoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        PlataformaPago::create([
            'nombre' => 'PayPal',
            'imagen' => 'paypal.png',
        ]);
        PlataformaPago::create([
            'nombre' => 'Visa',
            'imagen' => 'visa.png',
        ]);
        PlataformaPago::create([
            'nombre' => 'MasterCard',
            'imagen' => 'mastercard.png',
        ]);
        PlataformaPago::create([
            'nombre' => 'American Express',
            'imagen' => 'american_express.png',
        ]);
        PlataformaPago::create([
            'nombre' => 'Bitcoin',
            'imagen' => 'bitcoin.png',
        ]); 
    }
}
