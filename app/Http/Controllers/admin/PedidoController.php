<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\ItemPedido; 
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon; 
use Illuminate\Support\Facades\Schema;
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
    public function dashboard(Request $request)
    {
        // Filtros opcionales
        $estado = $request->get('estado');          // ej: 'Pagado','enviado','cancelado'
        $desde  = $request->get('desde');           // YYYY-MM-DD
        $hasta  = $request->get('hasta');           // YYYY-MM-DD

        // Tabla de pedidos (con filtros)
        $pedidosQ = DB::table('pedidos')
            ->join('users', 'users.id', '=', 'pedidos.user_id')
            ->select('pedidos.id', 'pedidos.estado', 'pedidos.fecha', 'pedidos.numero_guia', 'users.name as cliente');

        if ($estado) {
            $pedidosQ->where('pedidos.estado', $estado);
        }
        if ($desde) {
            $pedidosQ->whereDate('pedidos.fecha', '>=', $desde);
        }
        if ($hasta) {
            $pedidosQ->whereDate('pedidos.fecha', '<=', $hasta);
        }

        $pedidos = $pedidosQ->orderBy('pedidos.fecha', 'desc')->paginate(10)->appends($request->query());

        // KPI: Conteo por estatus (para tarjetas + doughnut)
        $byEstado = DB::table('pedidos')
            ->select('estado', DB::raw('COUNT(*) as total'))
            ->when($estado, fn($q) => $q->where('estado', $estado))
            ->when($desde, fn($q) => $q->whereDate('fecha', '>=', $desde))
            ->when($hasta, fn($q) => $q->whereDate('fecha', '<=', $hasta))
            ->groupBy('estado')
            ->pluck('total', 'estado')
            ->toArray();

        $estadoLabels = array_keys($byEstado);
        $estadoValues = array_values($byEstado);

        // KPI: Serie temporal (pedidos por día) para línea
        $serie = DB::table('pedidos')
            ->select(DB::raw('DATE(fecha) as dia'), DB::raw('COUNT(*) as total'))
            ->when($estado, fn($q) => $q->where('estado', $estado))
            ->when($desde, fn($q) => $q->whereDate('fecha', '>=', $desde))
            ->when($hasta, fn($q) => $q->whereDate('fecha', '<=', $hasta))
            ->groupBy('dia')
            ->orderBy('dia')
            ->get();

        $lineLabels = $serie->pluck('dia')->map(fn($d) => (string)$d)->toArray();
        $lineValues = $serie->pluck('total')->toArray();

        // Producto más vendido (con filtros aplicados al pedido)
        $top = DB::table('item_pedidos')
            ->join('pedidos', 'pedidos.id', '=', 'item_pedidos.pedido_id')
            ->leftJoin('productos', 'productos.id', '=', 'item_pedidos.producto_id')
            ->select(
                'item_pedidos.producto_id',
                DB::raw('COALESCE(productos.nombre, item_pedidos.nombre) as nombre'),
                DB::raw('SUM(item_pedidos.cantidad) as unidades'),
                DB::raw('SUM(item_pedidos.cantidad * item_pedidos.precio) as ingresos')
            )
            ->when($estado, fn($q) => $q->where('pedidos.estado', $estado))
            ->when($desde, fn($q) => $q->whereDate('pedidos.fecha', '>=', $desde))
            ->when($hasta, fn($q) => $q->whereDate('pedidos.fecha', '<=', $hasta))
            ->groupBy('item_pedidos.producto_id', 'productos.nombre', 'item_pedidos.nombre')
            ->orderByDesc(DB::raw('SUM(item_pedidos.cantidad)'))
            ->first();

        return view('admin.dashboard', [
            'pedidos'      => $pedidos,
            'f_estado'     => $estado,
            'f_desde'      => $desde,
            'f_hasta'      => $hasta,
            'estadoLabels' => $estadoLabels,
            'estadoValues' => $estadoValues,
            'lineLabels'   => $lineLabels,
            'lineValues'   => $lineValues,
            'topProducto'  => $top,
        ]);
    }

    public function exportPdf(Request $request)
    {
        $estado = $request->get('estado');
        $desde  = $request->get('desde');
        $hasta  = $request->get('hasta');

        $pedidosQ = DB::table('pedidos')
            ->join('users', 'users.id', '=', 'pedidos.user_id')
            ->select('pedidos.id', 'pedidos.estado', 'pedidos.fecha', 'pedidos.numero_guia', 'users.name as cliente');

        if ($estado) $pedidosQ->where('pedidos.estado', $estado);
        if ($desde)  $pedidosQ->whereDate('pedidos.fecha', '>=', $desde);
        if ($hasta)  $pedidosQ->whereDate('pedidos.fecha', '<=', $hasta);

        $pedidos = $pedidosQ->orderBy('pedidos.fecha','desc')->get();

        $pdf = Pdf::loadView('admin.report', [
            'pedidos' => $pedidos,
            'estado'  => $estado,
            'desde'   => $desde,
            'hasta'   => $hasta,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('pedidos.pdf');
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
public function unreadCount(Request $request)
{
    $defaultWindow = now()->subMinutes(10);

    $sinceRaw = $request->query('since');
    try {
        $clean = $sinceRaw ? preg_replace('/\.\d+Z$/', 'Z', $sinceRaw) : null; // quita .sssZ
        $since = $clean ? Carbon::parse($clean)->setTimezone(config('app.timezone')) : $defaultWindow;
    } catch (\Throwable $e) {
        $since = $defaultWindow;
    }

    $query = DB::table('pedidos');

    if (Schema::hasColumn('pedidos', 'created_at')) {
        $query->where('created_at', '>', $since->toDateTimeString());
    } else {
        $query->where(function ($q) use ($since) {
            $q->whereRaw('TIMESTAMP(`fecha`) > ?', [$since->toDateTimeString()])
              ->orWhereDate('fecha', '>=', $since->toDateString());
        });
    }

    $count = $query->count();

    return response()->json([
        'count' => $count,
        'now'   => now()->toIso8601String(),
        'since' => $since->toIso8601String(),
    ]);
}
    public function markSeen(Request $request)
    {
        // Si quisieras persistirlo por usuario, hazlo aquí.
        // Por ahora sólo devolvemos OK y el front guarda el timestamp.
        return response()->json(['ok' => true, 'now' => now()->toIso8601String()]);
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