<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carrito;
use App\Models\Producto;
use Illuminate\Support\Facades\Auth;


class CarritoController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

public function agregar(Request $request){
    $usuario = Auth::user();
    $carrito = $usuario->carrito;

    if (is_null($carrito)){
        $carrito = new Carrito();
        $usuario->carrito()->save($carrito);
    }

    $producto = Producto::find($request->id_producto);

    if (!$producto->cuenta_receptora_id) {
        return redirect()->back()->withErrors('Este producto no tiene una cuenta de PayPal asignada.');
    }

    // Verificar si ya hay productos en el carrito
    $cuentasEnCarrito = $carrito->productos->pluck('cuenta_receptora_id')->unique();

    if ($cuentasEnCarrito->count() > 0 && !$cuentasEnCarrito->contains($producto->cuenta_receptora_id)) {
        return redirect()->back()->withErrors('No se puede agregar este producto al carrito porque tiene una cuenta de PayPal diferente a los productos existentes.');
    }

    // Agregar el producto al carrito
    $carrito->productos()->syncWithoutDetaching([$producto->id => ['cantidad' => 1]]);

    return redirect()->back()->with('success', 'Producto agregado al carrito.');
}
public function mostrar()
{
    $usuario = Auth::user();
    $carrito = $usuario->carrito;

    if (is_null($carrito)) {
        $carrito = new Carrito();
        $usuario->carrito()->save($carrito);
    }

    $productosCarrito = $carrito->productos;

    // Obtenemos la cuenta de PayPal del primer producto del carrito
    $primerProducto = $productosCarrito->first();
    $cuentaPaypalId = $primerProducto->cuenta_receptora_id ?? null;

    // Sugerencias: otros productos con la misma cuenta de PayPal y stock disponible
    $sugerencias = Producto::where('cuenta_receptora_id', $cuentaPaypalId)
        ->whereNotIn('id', $productosCarrito->pluck('id'))
        ->where('stock', '>', 0)
        ->take(5)
        ->get();

    return view('carrito', [
        'productos'   => $productosCarrito,
        'sugerencias' => $sugerencias
    ]);
}
        public function modificar(Request $request){
            $usuario = Auth::user();
            $carrito = $usuario->carrito;
            $cantidad = $request->cantidad;
            $producto = Producto::find($request->id_producto);
            $carrito->productos()->updateExistingPivot($producto->id, ['cantidad' => $cantidad]);

            return view('carrito',['productos'=>$carrito->productos]);
        }
        public function eliminar(Request $request){
            $usuario = Auth::user();
            $carrito = $usuario->carrito;
            $producto = Producto::find($request->id_producto);
            $carrito->productos()->detach($producto->id);

            return view('carrito', ['productos'=>$carrito->productos]);
        }
}
