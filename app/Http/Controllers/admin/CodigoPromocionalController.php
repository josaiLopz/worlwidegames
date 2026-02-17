<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\CodigoPromocional;

class CodigoPromocionalController extends Controller
{
    public function index()
    {
        $promociones = CodigoPromocional::orderBy('id', 'desc')->paginate(10);
        return view('admin.codigo_promocional.index', compact('promociones'));
    }

    public function crear()
    {
        return view('admin.codigo_promocional.form');
    }

    public function guardar(Request $request)
    {
        $request->validate([
            'codigo' => 'nullable|string|unique:codigo_promocionals,codigo',
            'tipo' => 'required|in:fijo,porcentaje',
            'descuento' => 'required|numeric|min:1',
            'fecha_ini' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_ini',
        ]);
        $promo = new CodigoPromocional();
        $promo->codigo = $request->codigo;
        $promo->tipo = $request->tipo;
        $promo->descuento = $request->descuento;
        $promo->fecha_ini = $request->fecha_ini;
        $promo->fecha_fin = $request->fecha_fin;
        $promo->save();
    
        return redirect()->route('promocional.index')->with('success', 'Código promocional creado correctamente.');
    }
    //     CodigoPromocional::create([
    //         'codigo' => $request->codigo ?: strtoupper(substr(md5(uniqid()), 0, 8)),
    //         'descuento' => $request->descuento,
    //         'fecha_ini' => $request->fecha_ini,
    //         'fecha_fin' => $request->fecha_fin,
    //     ]);

    //     return redirect()->route('promocional.index')->with('success', 'Código creado correctamente');
    // }

    public function editar($id)
    {
        $promo = CodigoPromocional::findOrFail($id);
        return view('admin.codigo_promocional.form', compact('promo'));
    }

    public function actualizar(Request $request, $id)
    {
        $promo = CodigoPromocional::findOrFail($id);

        $request->validate([
            'codigo' => "required|string|unique:codigo_promocionals,codigo,{$promo->id}",
            'descuento' => 'required|numeric|min:1',
            'fecha_ini' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_ini',
        ]);

        $promo->update($request->all());

        return redirect()->route('promocional.index')->with('success', 'Código actualizado');
    }

    public function eliminar($id)
    {
        CodigoPromocional::findOrFail($id)->delete();
        return redirect()->route('promocional.index')->with('success', 'Código eliminado');
    }
}
