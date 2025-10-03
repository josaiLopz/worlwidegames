<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Categoria;


class WelcomeController extends Controller
{
    //
    public function index(){
        return view('welcome', ['productos'=>Producto::all(), 'categorias' => Categoria::all() ]);
    }
}
