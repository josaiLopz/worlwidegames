<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class PedidoController extends Controller
{
    //
    private $pedidos;

    public function __construct()
    {
        $this->pedidos = DB::table('pedidos')
        ->join('users','users.id', '=', 'pedidos.user_id')
        ->select('pedidos.id', 'pedidos.estado', 'pedidos.fecha', 'users.name as cliente')
        ->paginate(10);
    }
    public function index()
    {
        return view('admin/home', [
            'pedidos' => $this->pedidos
        ]);
    }

    public function mostrar(Request $request)
    {
        $pedido = Pedido::find($id);
        $items = $pedido->items();
        return view('admin.item', [
            'productos' => $items,
            'pedidos' => $this->$pedidos;
        ]);
    }
}
