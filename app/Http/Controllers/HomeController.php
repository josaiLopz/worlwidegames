<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Carrito;
use Illuminate\Support\Facades\Auth;
use App\Models\Estado;
use App\Models\Perfil;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {   
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
public function index()
{
    $productos = Producto::paginate(20);

    $categorias = Producto::with('categoria') 
                    ->get()
                    ->map(function($p){
                        return $p->categoria->nombre ?? $p->categoria ?? 'Sin categoria';
                    })
                    ->unique()
                    ->sort()
                    ->values();

    return view('home', compact('productos', 'categorias'));
}

    public function showProducto($id)
{
    $producto = \App\Models\Producto::findOrFail($id);
    return view('productos.show', compact('producto'));
}


}
