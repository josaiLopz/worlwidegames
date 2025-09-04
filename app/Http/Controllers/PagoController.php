<?php

namespace App\Http\Controllers;
use App\Models\Carrito;
use App\Models\Producto;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Perfil;
use App\Models\Estado;
use App\Models\Envio;
use App\Models\PlataformaPago;
use App\Models\CodigoPromocional;


class PagoController extends Controller
{ 
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

public function index()
{
    $usuario = Auth::user();
    $perfil  = $usuario->perfil;

    $direccion = optional($perfil)->direccion;
    $ciudad    = optional($perfil)->ciudad;
    $estado    = optional($perfil)->estado;
    $codigo    = optional($perfil)->codigo;
    $telefono  = optional($perfil)->telefono;
    $envio = Envio::first();
    $total = 0;
    $subtotalProductos = 0;
    $productos = $usuario->carrito->productos;
    foreach($productos as $producto)
    {
        $subtotal = $producto->precio * $producto->pivot->cantidad;
        $subtotalProductos = $subtotalProductos + $subtotal;
    }
    $impuestos = $subtotalProductos * 0.16;
    $total = $subtotalProductos + $envio->precio + $impuestos;
    session()->put('total',$total);

    return view('pago', [
        'direccion' => optional($perfil)->direccion,
        'ciudad'    => optional($perfil)->ciudad,
        'estado' => optional(optional($perfil)->estado)->nombre,
        // 'estado'    => optional($perfil)->estado->nombre,
        'codigo'    => optional($perfil)->codigo,
        'telefono'  => optional($perfil)->telefono,
        'plataformas' => PlataformaPago::all(),
        'envio' => $envio,
        'subtotalProductos' => $subtotalProductos,
        'impuestos' => $impuestos,
        'total' => $total

    ]);

    }

    public function aplicarDescuento(Request $request) {
    $codigo = CodigoPromocional::where('codigo', $request->codigoPromo)->first();
    $porcentajeDescuento = 0;

    if ($codigo && now()->toDateString() >= $codigo->fecha_ini && now()->toDateString() <= $codigo->fecha_fin) {
        $porcentajeDescuento = $codigo->descuento;
    }

    $usuario = Auth::user();
    $perfil  = $usuario->perfil;
    $direccion = $perfil->direccion;
    $ciudad    = $perfil->ciudad;
    $estado    = $perfil->estado;
    $codigoPerfil    = $perfil->codigo;
    $telefono  = $perfil->telefono;
    $envio = Envio::first();

    $subtotalProductos = 0;
    foreach($usuario->carrito->productos as $producto)
    {
        $subtotalProductos += $producto->precio * $producto->pivot->cantidad;
    }
    $impuestos = $subtotalProductos * 0.16;
    $descuento = $subtotalProductos * ($porcentajeDescuento / 100);
    $total = $subtotalProductos + $envio->precio + $impuestos - $descuento;
    session()->put('total',$total);
// dd($envio->toArray());
    return view('pago', [
        'direccion'=> $direccion,
        'ciudad'=> $ciudad,
        'estado'=> $estado->nombre,
        'codigo'=> $codigoPerfil,
        'telefono'=> $telefono,
        'plataformas'=> PlataformaPago::all(),
        'envio'=> $envio,
        'subtotalProductos' => $subtotalProductos,
        'impuestos' => $impuestos,
        'total' => $total,
        'descuento' => $descuento,
        'codigoIngresado' => $request->codigoPromo,
        'porcentajeDescuento' => $porcentajeDescuento
    ]);
}

        
}
