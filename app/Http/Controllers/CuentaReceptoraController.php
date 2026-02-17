<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CuentaReceptora;
use App\Models\PlataformaPago;

class CuentaReceptoraController extends Controller
{
    public function index()
    {
        $cuentas = CuentaReceptora::with('plataforma')->get();
        return view('cuentas.index', compact('cuentas'));
    }

    public function create()
    {
        $plataformas = PlataformaPago::all();
        return view('cuentas.create', compact('plataformas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'plataforma_pago_id' => 'required|exists:plataforma_pagos,id',
            'tipo_cuenta' => 'required|in:tarjeta,banco,paypal',
            'titular' => 'required|string|max:255',
            'numero_cuenta' => 'nullable|string|max:30',
            'correo_paypal' => 'nullable|email',
            'banco' => 'nullable|string|max:255',
            'paypal_client_id' => 'nullable|string|max:255',
            'paypal_secret' => 'nullable|string|max:255',
        ]);

        CuentaReceptora::create($request->all());

        return redirect()->route('cuentas.index')->with('success', 'Cuenta receptora agregada correctamente.');
    }

    public function edit(CuentaReceptora $cuenta)
    {
        $plataformas = PlataformaPago::all();
        return view('cuentas.edit', compact('cuenta', 'plataformas'));
    }

    public function update(Request $request, CuentaReceptora $cuenta)
    {
        $request->validate([
            'plataforma_pago_id' => 'required|exists:plataforma_pagos,id',
            'tipo_cuenta' => 'required',
            'titular' => 'required|string|max:255',
            'paypal_client_id' => 'nullable|string|max:255',
            'paypal_secret' => 'nullable|string|max:255',
        ]);

        $cuenta->update($request->all());

        return redirect()->route('cuentas.index')->with('success', 'Cuenta actualizada correctamente.');
    }

    public function destroy(CuentaReceptora $cuenta)
    {
        $cuenta->delete();
        return redirect()->route('cuentas.index')->with('success', 'Cuenta eliminada correctamente.');
    }
}
