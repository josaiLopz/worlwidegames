<?php

namespace Database\Seeders;
use App\Models\Moneda;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MonedaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Moneda::create([
            'iso' => 'MXN',
        ]);
        Moneda::create([
            'iso' => 'USD',
        ]);
        Moneda::create([
            'iso' => 'EUR',
        ]);
        Moneda::create([
            'iso' => 'GBP',
        ]);
        Moneda::create([
            'iso' => 'JPY',
        ]);
        Moneda::create([
            'iso' => 'AUD',
        ]);
    }
}
