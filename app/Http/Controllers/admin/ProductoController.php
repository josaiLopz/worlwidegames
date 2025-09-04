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
        ->paginate(15);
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
        ->paginate(15);
        return view('admin.producto', ['productos' => $productos]);
    }
    public function registrar(Request $request)
    {
        $imagen = new Imagen();
        $producto = new Producto();
        
        $nombre = $request->nombre;
        $precio = $request->precio;
        $descripcion = $request->descripcion;
        $ruta = $request->file('imagen')->store('img/productos');
        $imagen->ruta = $ruta;
        $imagen->descripcion = $request->descImagen;
        
        $producto->nombre = $nombre;
        $producto->precio = $precio;
        $producto->descripcion = $descripcion;
        $producto->save();
        $producto->imagenes()->save($imagen);
        
        return redirect()->route('producto.index');
    }
}
