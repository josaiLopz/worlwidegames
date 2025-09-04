<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call(ProductoTableSeeder::Class);
        $this->call(EstadoTableSeeder::Class);
        $this->call(PlataformaPagoTableSeeder::Class);
        $this->call(EnvioTableSeeder::Class);
        $this->call(MonedaTableSeeder::Class);
        $this->call(CodigoPromocionalTableSeeder::Class);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
