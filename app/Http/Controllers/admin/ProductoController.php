<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Imagen;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\CodigoPromocional;


class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::with('categoria')
        ->orderBy('id', 'desc')
        ->paginate(10);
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
    $opc   = $request->opc;   
    $valor = $request->valor; 

    $query = Producto::query()->with('categoria');

    if (!empty($valor)) {
        switch ($opc) {
            case 'nombre':
            case 'descripcion':
                $query->where(function($q) use ($valor) {
                    $q->where('nombre', 'like', "%{$valor}%")
                      ->orWhere('descripcion', 'like', "%{$valor}%");
                });
                break;

            case 'categoria_id':
                $query->where('categoria_id', $valor);
                break;

            case 'precio':
                $query->where('precio', '>=', $valor);
                break;

            default:
                $query->where($opc, '>=', $valor);
                break;
        }
    }

    $productos  = $query->paginate(10);
    $categorias = Categoria::orderBy('nombre')->get(['id', 'nombre']);

    return view('admin.producto', compact('productos', 'categorias'));
}

public function registrar(Request $request)
{
    $producto = isset($request->producto_id) ? Producto::find($request->producto_id) : new Producto();

    $producto->nombre = $request->nombre;
    $producto->precio = $request->precio;
    $producto->descripcion = $request->descripcion;
    $producto->categoria_id = $request->categoria_id;
    $producto->cuenta_receptora_id = $request->cuenta_receptora_id;
    $producto->stock = $request->stock;
    $producto->save();

    if ($request->has('descImagen')) {
        foreach ($request->descImagen as $clave => $valor) {
            $imagen = isset($request->idImagen[$clave]) ? Imagen::find($request->idImagen[$clave]) : null;

            $quitar = isset($request->quitarImagen[$clave]) && $request->quitarImagen[$clave] == 1;

            if ($quitar && $imagen) {
                if ($imagen->ruta && file_exists(storage_path('app/' . $imagen->ruta))) {
                    unlink(storage_path('app/' . $imagen->ruta));
                }
                $imagen->delete();
                continue;
            }

            if (($imagen && $imagen->ruta) || (isset($request->imagen[$clave]) && $request->imagen[$clave]->isValid())) {

                if (!$imagen) {
                    $imagen = new Imagen();
                }

                $imagen->descripcion = $valor;

                if (isset($request->imagen[$clave]) && $request->imagen[$clave]->isValid()) {
                    $archivo = $request->imagen[$clave];
                    $ruta = $archivo->store('img/productos');
                    $imagen->ruta = $ruta;
                }

                $producto->imagenes()->save($imagen);
            }
        }
    }

    if ($request->hasFile('imagenNueva')) {
        foreach ($request->imagenNueva as $clave => $archivo) {
            if ($archivo->isValid()) {
                $imagen = new Imagen();
                $imagen->ruta = $archivo->store('img/productos');
                $imagen->descripcion = $request->descImagenNueva[$clave] ?? '';
                $producto->imagenes()->save($imagen);
            }
        }
    }

    return redirect()->route('producto.index')
                     ->with('ok', $request->producto_id ? 'Producto actualizado correctamente.' : 'Producto registrado correctamente.');
}

    public function editar(Request $request)
    {
        $producto = Producto::findOrFail($request->id);
        $categorias = Categoria::orderBy('nombre')->get(['id','nombre']);
        $cuentasReceptoras = \App\Models\CuentaReceptora::all();
        return view('admin.formularioProducto', compact('producto','categorias', 'cuentasReceptoras'));
    }
        
    public function promocion($id)
    {
        $producto = Producto::findOrFail($id);
        $promociones = CodigoPromocional::where('fecha_fin', '>=', now())->get();
        return view('productos.aplicarPromocion', compact('producto', 'promociones'));
    }
    
    public function aplicarPromocion(Request $request, $id)
    {
        $request->validate([
            'promocion_id' => 'required|exists:codigo_promocionals,id',
        ]);
    
        $producto = Producto::findOrFail($id);
        $producto->promociones()->syncWithoutDetaching([$request->promocion_id]);
    
        return redirect()->route('producto.promocion', $producto->id)
                         ->with('success', 'Promoci¨®n aplicada correctamente.');
    }
    
    
}