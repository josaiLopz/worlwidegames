<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pedido;
use App\Models\Producto;
class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = DB::table('pedidos')
            ->join('users', 'users.id', '=', 'pedidos.user_id')
            ->select('pedidos.id', 'pedidos.estado', 'pedidos.fecha', 'pedidos.numero_guia', 'users.name as cliente')
            ->paginate(10);

        return view('admin.home', ['pedidos' => $pedidos]);
    }

    public function mostrar($id)
    {
        $pedido = Pedido::findOrFail($id);

        $items = $pedido->items;

        return view('admin.item', [
            'productos' => $items,
            'pedidos' => DB::table('pedidos')
                ->join('users', 'users.id', '=', 'pedidos.user_id')
                ->select('pedidos.id', 'pedidos.estado', 'pedidos.fecha', 'pedidos.numero_guia','users.name as cliente')
                ->paginate(10)
        ]);
    }
    public function seguimiento(Request $request)
{
    $pedido_id = $request->pedido_id;
    $estadoNuevo = $request->estado;

    $pedido = Pedido::with('items')->findOrFail($pedido_id);
    $estadoAnterior = $pedido->estado;

    $pedido->estado = $estadoNuevo;

    if ($estadoNuevo == 'enviado') {
        $pedido->numero_guia = $request->numero_guia;
    } else {
        $pedido->numero_guia = null;
    }

    DB::transaction(function () use ($pedido, $estadoAnterior) {
        // Reponer stock sólo si pasamos a 'cancelado' y antes no estaba 'cancelado'
        if ($pedido->estado === 'cancelado' && $estadoAnterior !== 'cancelado') {
            foreach ($pedido->items as $item) {
                // Si tu negocio decide no reponer cuando ya estaba enviado, puedes condicionar con $estadoAnterior
                Producto::where('id', $item->producto_id)->increment('stock', $item->cantidad);
            }
        }
        $pedido->save();
    });

    $pedidos = DB::table('pedidos')
        ->join('users', 'users.id', '=', 'pedidos.user_id')
        ->select('pedidos.id', 'pedidos.estado', 'pedidos.fecha', 'pedidos.numero_guia', 'users.name as cliente')
        ->paginate(10);

    return view('admin.home', compact('pedidos'))
        ->with('success', 'Estado actualizado correctamente');
}
/*     public function seguimiento(Request $request)
{
    $pedido_id = $request->pedido_id;
    $estado = $request->estado;

    $pedido = Pedido::findOrFail($pedido_id);
    $pedido->estado = $estado;

    if ($estado == 'enviado') {
        $pedido->numero_guia = $request->numero_guia;
    }else {
        $pedido->numero_guia = null;
    }
    $pedido->save();

    $pedidos = Pedido::paginate(10); 

    return view('admin.home', compact('pedidos'))
        ->with('success', 'Estado actualizado correctamente');
} */
public function filtrar(Request $request)
{
    $opc = $request->opc;
    $valor = $request->valor;
    $operador = '=';

    if ($opc == 'fecha') {
        $operador = '>';
    }

    $query = DB::table('pedidos')
        ->join('users', 'users.id', '=', 'pedidos.user_id')
        ->select('pedidos.id','pedidos.estado','pedidos.fecha','pedidos.numero_guia', 'users.name as cliente');

    if (!empty($valor)) {
        $query->where($opc, $operador, $valor);
    }

    $pedidos = $query->paginate(10);

    return view('admin.home', ['pedidos' => $pedidos]);
}
//  public function filtrar(Request $request)
//     {
//         $opc = $request->opc;
//         $valor = $request->valor;
//         $operador = '=';
//         if($opc == 'fecha')
//         {
//             $operador = '>'; 
//         }
        
//         $pedidos = DB::table('pedidos')
//             ->join('users','users.id','=','pedidos.user_id')
//             ->select('pedidos.id','pedidos.estado','pedidos.fecha','users.name as cliente')
//             ->where($opc,$operador,$valor)
//             ->paginate(15);
//         return view('admin.home',['pedidos'=>$pedidos]);

//     }
}