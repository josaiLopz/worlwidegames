<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nombre' => 'Libros', 'descripcion' => 'Todas las categorías de libros'],
            ['nombre' => 'Revistas', 'descripcion' => null],
            ['nombre' => 'Accesorios', 'descripcion' => null],
        ];
        foreach ($data as $item) { Categoria::firstOrCreate(['nombre'=>$item['nombre']], $item); }
    }
}

