<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $categorias = Categoria::orderBy('nombre')->paginate(12);
        return view('admin.categorias.index', compact('categorias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.categorias.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $data = $request->validate([
            'nombre' => 'required|string|max:120|unique:categorias,nombre',
            'descripcion' => 'nullable|string',
            'portada' => 'nullable|image|max:2048',
            'color' => 'nullable|string',
            'tipo' => 'required|in:producto,servicio',
            
        ]);
        
        if ($request->hasFile('portada')) {
            $file = $request->file('portada');
            $name = $file->hashName(); // nombre único
            $file->move(public_path('categorias'), $name); // << guarda en /public/categorias
            $data['portada'] = 'categorias/'.$name;       // << guarda ruta relativa desde /public
        }
        Categoria::create ($data);
        return redirect()->route('categoria.index')->with('ok', 'Categoría creada con éxito');
    }

    /**
     * Display the specified resource.
     */
    public function show(Categoria $categoria)
    {
        //
        return view('admin.categorias.show', ['categoria' => $categoria]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Categoria $categoria)
    {
        //
        return view('admin.categorias.edit', compact('categoria'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categoria $categoria)
    {
        //
        $data = $request->validate([
            'nombre' => 'required|string|max:120|unique:categorias,nombre,' . $categoria->id,
            'descripcion' => 'nullable|string',
            'portada' => 'nullable|image|max:2048',
            'color' => 'nullable|string',
            'tipo' => 'required|in:producto,servicio',
        ]);
        if ($request->hasFile('portada')) {
            $file = $request->file('portada');
            $name = $file->hashName(); // nombre único
            $file->move(public_path('categorias'), $name); // << guarda en /public/categorias
            $data['portada'] = 'categorias/'.$name;       // << guarda ruta relativa desde /public
        }
        $categoria->update($data);
        return redirect()->route('categoria.index')->with('ok', 'Categoría actualizada con éxito');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categoria $categoria)
    {
        //
        if ($categoria->productos()->exists()){
            return back()->withErrors(['message' => 'No puedes eliminar una categoría asociada a productos']);
        }
        $categoria->delete();
        return redirect()->route('categoria.index')->with('ok', 'Categoría eliminada con éxito');
    }
}
