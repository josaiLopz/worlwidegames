<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\Producto;
use App\Models\Categoria;

class PublicPageController extends Controller
{
    public function index()
    {
        $page = Page::where('slug', 'inicio')
                    ->where('is_active', true)
                    ->with(['contentBlocks' => function($q) {
                        $q->where('is_active', true)->orderBy('order');
                    }])
                    ->firstOrFail();

        $blocks = $page->contentBlocks; 

        $productos = Producto::with('imagenes')->get();
        $categorias = Categoria::all();

        return view('pages.show', compact('page', 'blocks', 'productos', 'categorias'));
    }
}
