<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventarioController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $productos = Producto::query()
            ->when($q, fn($qq) => $qq->where('nombre','like',$q.'%'))
            ->orderBy('nombre')
            ->paginate(15);
        return view('admin.inventario.index', compact('productos','q'));
    }

    public function kardex(Producto $producto)
    {
        $movimientos = $producto->movimientos()->paginate(20);
        return view('admin.inventario.kardex', compact('producto','movimientos'));
    }

    public function crearMovimiento(Producto $producto)
    {
        return view('admin.inventario.movimiento', compact('producto'));
    }

    public function guardarMovimiento(Request $request, Producto $producto)
    {
        $data = $request->validate([
            'tipo'       => 'required|in:entrada,salida,ajuste',
            'cantidad'   => 'required|integer|min:1',
            'motivo'     => 'nullable|string|max:255',
            'referencia' => 'nullable|string|max:255',
        ]);

        return DB::transaction(function () use ($producto, $data) {
            $anterior = $producto->stock_actual;

            // Calcula variación
            $delta = $data['cantidad'];
            if ($data['tipo'] === 'salida') $delta = -$delta;
            if ($data['tipo'] === 'ajuste') {
                // Para ajuste, interpretamos cantidad como delta (+/-)
                // Si quieres que ajuste sea "setear stock", cambia esta lógica.
                // Aquí permitimos cantidad positiva o negativa?
                // Como validamos min:1, asumimos ajuste = delta; si se requiere negativo, usa otro form.
            }

            $nuevo = $anterior + $delta;
            if ($nuevo < 0) {
                return back()->withErrors(['message' => 'Stock insuficiente para realizar la salida/ajuste.'])
                             ->withInput();
            }

            $producto->update(['stock_actual' => $nuevo]);

            MovimientoInventario::create([
                'producto_id'    => $producto->id,
                'tipo'           => $data['tipo'],
                'cantidad'       => $data['cantidad'],
                'stock_anterior' => $anterior,
                'stock_nuevo'    => $nuevo,
                'motivo'         => $data['motivo'] ?? null,
                'referencia'     => $data['referencia'] ?? null,
                'user_id'        => auth()->id(),
            ]);

            return redirect()
                ->route('inventario.kardex', $producto)
                ->with('ok','Movimiento registrado');
        });
    }
}