<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Imagen;
use App\Models\Producto;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = DB::table('productos')
        ->paginate(11);
        return view('admin.producto', ['productos' => $productos]);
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
        if($opc == 'nombre')
        {
            $operador = 'like'; 
            $valor = $valor . '%';
        }

        $productos = DB::table('productos')
        ->where($opc,$operador,$valor)
        ->paginate(10);
        return view('admin.producto', ['productos' => $productos]);
    }
       public function registrar(Request $request)
    {
        $producto = new Producto();

        $nombre = $request->nombre;
        $precio = $request->precio;
        $descripcion = $request->descripcion;

        if (isset($request->producto_id))
        {
            $id = $request->producto_id;
            $producto = Producto::find($id);
        }

        $producto->nombre = $nombre;
        $producto->precio = $precio;
        $producto->descripcion = $descripcion;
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
        return view('admin.formularioProducto', ['producto' => $producto]);
    }
        
}
