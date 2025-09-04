<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Estado;
use App\Models\Perfil;
use App\Models\Envio; 
use App\Models\PlataformaPago;

class PerfilController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function editar()
    {
        $usuario = Auth::user();
        $perfil = $usuario->perfil;

        $direccion = $perfil?->direccion;
        $ciudad = $perfil?->ciudad;
        $estado = $perfil?->estado_id;
        $codigoPostal = $perfil?->codigo;
        $telefono = $perfil?->telefono;

        $estados = Estado::orderBy('nombre')->pluck('nombre', 'id')->all();

        return view('perfil', compact('direccion', 'ciudad', 'estado', 'codigoPostal', 'telefono', 'estados'));
    }

    public function registrar(Request $request)
    {
        $usuario = Auth::user();
        $perfil = $usuario->perfil;

        if (is_null($perfil)) {
            $perfil = new Perfil();
        }

        $perfil->user_id = $usuario->id; 
        $perfil->direccion = $request->direccion;
        $perfil->estado_id = $request->estado;
        $perfil->ciudad = $request->ciudad;
        $perfil->codigo = $request->codigoPostal;
        $perfil->telefono = $request->telefono;

        $perfil->save();

        $direccion = $perfil->direccion;
        $ciudad = $perfil->ciudad;
        $estado = $perfil->estado?->nombre;
        $codigo = $perfil->codigo; 
        $telefono = $perfil->telefono;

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
        $total = $subtotalProductos + $envio->costo + $impuestos;


        return view('pago', [
            'direccion' => $direccion,
            'ciudad' => $ciudad,
            'estado' => $estado,
            'codigo' => $codigo,
            'telefono' => $telefono,
            'plataformas' => PlataformaPago::all(),
            'envios' => $envio,
            'subtotalProductos' => $subtotalProductos,
            'impuestos' => $impuestos,
            'total' => $total
        ]);
    }

    public function modificar(Request $request)
    {
        $usuario = Auth::user();
        $perfil = $usuario->perfil;

        $direccion = $perfil?->direccion;
        $ciudad = $perfil?->ciudad;
        $estado = $perfil?->estado_id;
        $codigoPostal = $perfil?->codigo;
        $telefono = $perfil?->telefono;

        return view('perfil', [
            'estados' => Estado::orderBy('nombre')->pluck('nombre', 'id')->all(),
            'direccion' => $direccion,
            'ciudad' => $ciudad,
            'estado' => $estado,
            'codigoPostal' => $codigoPostal,
            'telefono' => $telefono,
            'plataformas' => PlataformaPago::all(),
        ]);
    }
}

