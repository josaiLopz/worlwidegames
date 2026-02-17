<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Page;

class SearchController extends Controller
{
    public function buscar(Request $request)
    {
        // Recoger la búsqueda
        $query = $request->input('q');

        // Si no hay búsqueda, redirige al home
        if (!$query) {
            return redirect('/')->with('warning', 'Introduce algo para buscar.');
        }

        // BUSCAR PRODUCTOS
        $productos = Product::where(function($q) use ($query) {
            $q->where('name', 'LIKE', "%{$query}%")
              ->orWhere('description', 'LIKE', "%{$query}%");
        })->get();

        // BUSCAR PÁGINAS
        $paginas = Page::where(function($q) use ($query) {
            $q->where('title', 'LIKE', "%{$query}%")
              ->orWhere('content', 'LIKE', "%{$query}%");
        })->get();

        // Retornar vista con resultados, sin cache
        return response()->view('buscar.resultados', compact('query', 'productos', 'paginas'))
                       ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }
}
