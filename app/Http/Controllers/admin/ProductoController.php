<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Imagen;
use App\Models\Producto;
use App\Models\Categoria;


class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::with('categoria')
        ->orderBy('id', 'desc')
        ->paginate(11);
        $categorias = Categoria::orderBy('nombre')->get(['id', 'nombre']);
        return view('admin.producto', compact('productos','categorias'));
    }
    public function eliminar(Request $request)
    {
        try
        {
            $idProducto = $request->producto_id;
            Producto::find($idProducto)->delete();
        }
        catch (\Exception $exception)
        {
            return redirect()->route('producto.index')
            ->withErrors(['message' => 'Error al eliminar el producto']);
        }
        return redirect()->route('producto.index');
    }
    public function filtrar(Request $request)
    {
        $opc = $request->opc;
        $valor = $request->valor;
        $operador = '>=';
        $query = Producto::query()->with('categoria');
        if($opc == 'nombre')
        {
            $query->where('nombre','like',$valor.'%');
        } elseif ($opc === 'categoria_id') {
            $query->where('categoria_id', $valor);
        }else {
            $query->where($opc, $operador, $valor);
        }

        $productos  = $query->paginate(10);
        $categorias = Categoria::orderBy('nombre')->get(['id','nombre']);
    
        return view('admin.producto', compact('productos','categorias'));
    }
       public function registrar(Request $request)
    {
        $producto = new Producto();

        $nombre = $request->nombre;
        $precio = $request->precio;
        $descripcion = $request->descripcion;
        $categoria = $request->input('categoria_id');
        $stock = $request->stock;

        if (isset($request->producto_id))
        {
            $id = $request->producto_id;
            $producto = Producto::find($id);
        }

        $producto->nombre = $nombre;
        $producto->precio = $precio;
        $producto->descripcion = $descripcion;
        $producto->categoria_id = $categoria;
        $producto->stock = $stock;
        $producto->save();

        foreach($request->descImagen as $clave => $valor )
        {
            $imagen = new Imagen(); 
            if (isset($request->idImagen[$clave]))
            {
                $id = $request->idImagen[$clave];
                $imagen = Imagen::find($id);
            }
            
            $imagen->descripcion = $valor;
            
            
            if (isset($request->imagen[$clave]))
            {
                $campo = $request->imagen[$clave];
                
                $ruta = $campo->store('img/productos');
                $imagen->ruta = $ruta;
            }
            $producto->imagenes()->save($imagen);
            
        }
        
        return redirect()->route('producto.index');

    }
    public function editar(Request $request)
    {
        $producto = Producto::findOrFail($request->id);
        $categorias = Categoria::orderBy('nombre')->get(['id','nombre']);
        return view('admin.formularioProducto', compact('producto','categorias'));
    }
        
}
