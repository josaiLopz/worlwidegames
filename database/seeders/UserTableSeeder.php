<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $usuario = User::create([
            'name' => 'jose',
            'email' => 'intzinjose1498472@gmail.com',
            'password' =>Hash::make('123456'),
            'is_admin' => '1'
        ]);
    }
}
