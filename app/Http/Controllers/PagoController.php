<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Envio;
use App\Models\PlataformaPago;
use App\Models\CodigoPromocional;

class PagoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Mostrar pantalla de pago
    public function index()
    {
        $usuario = Auth::user();
        $perfil  = $usuario->perfil;

        $direccion = optional($perfil)->direccion;
        $ciudad    = optional($perfil)->ciudad;
$estado = optional(optional($perfil)->estado)->nombre;
$codigo    = optional($perfil)->codigo;
        $telefono  = optional($perfil)->telefono;

        $envio = Envio::first() ?: (object) ['precio' => 0];

        $subtotalProductos = 0;

        foreach ($usuario->carrito->productos as $producto) {
            $precioUnitario = $producto->precio;

            $promo = $producto->promociones()
                              ->where('fecha_ini', '<=', now())
                              ->where('fecha_fin', '>=', now())
                              ->first();

            if ($promo) {
                $precioUnitario = $promo->tipo === 'fijo'
                    ? max($producto->precio - $promo->descuento, 0)
                    : round($producto->precio * (1 - $promo->descuento / 100), 2);
            }

            $subtotalProductos += $precioUnitario * $producto->pivot->cantidad;
        }

        $impuestos = $subtotalProductos * 0.16;
        $descuento = 0;
        $total = $subtotalProductos + $envio->precio + $impuestos - $descuento;

        session()->put('total', $total);

        return view('pago', [
            'direccion' => $direccion,
            'ciudad' => $ciudad,
            'estado' => $estado,
            'codigo' => $codigo,
            'telefono' => $telefono,
            'plataformas' => PlataformaPago::all(),
            'envio' => $envio,
            'subtotalProductos' => $subtotalProductos,
            'impuestos' => $impuestos,
            'descuento' => $descuento,
            'total' => $total,
            'codigoIngresado' => null,
            'porcentajeDescuento' => null
        ]);
    }

    // Aplicar código promocional
    public function aplicarDescuento(Request $request)
    {
        $usuario = Auth::user();
        $perfil  = $usuario->perfil;

        $envio = Envio::first();
        if (!$envio) {
            $envio = (object) ['precio' => 0];
        }
        $subtotalProductos = 0;
        foreach ($usuario->carrito->productos as $producto) {
            $precioUnitario = $producto->precio;

            $promo = $producto->promociones()
                              ->where('fecha_ini', '<=', now())
                              ->where('fecha_fin', '>=', now())
                              ->first();

            if ($promo) {
                $precioUnitario = $promo->tipo === 'fijo'
                    ? max($producto->precio - $promo->descuento, 0)
                    : round($producto->precio * (1 - $promo->descuento / 100), 2);
            }

            $subtotalProductos += $precioUnitario * $producto->pivot->cantidad;
        }

        // Buscar código promocional válido
        $codigoPromo = CodigoPromocional::where('codigo', $request->codigoPromo)
                                        ->where('fecha_ini', '<=', now())
                                        ->where('fecha_fin', '>=', now())
                                        ->first();

        $porcentajeDescuento = $codigoPromo ? $codigoPromo->descuento : 0;
        $descuento = $subtotalProductos * ($porcentajeDescuento / 100);

        $impuestos = $subtotalProductos * 0.16;
        $total = $subtotalProductos + $envio->precio + $impuestos - $descuento;

        session()->put('total', $total);

        return view('pago', [
            'direccion' => optional($perfil)->direccion,
            'ciudad' => optional($perfil)->ciudad,
            'estado' => optional($perfil->estado)->nombre,
            'codigo' => optional($perfil)->codigo,
            'telefono' => optional($perfil)->telefono,
            'plataformas' => PlataformaPago::all(),
            'envio' => $envio,
            'subtotalProductos' => $subtotalProductos,
            'impuestos' => $impuestos,
            'descuento' => $descuento,
            'total' => $total,
            'codigoIngresado' => $request->codigoPromo,
            'porcentajeDescuento' => $porcentajeDescuento
        ]);
    }
}
