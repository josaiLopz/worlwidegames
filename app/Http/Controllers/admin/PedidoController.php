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
use Illuminate\Support\Facades\Mail;
class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = DB::table('pedidos')
            ->join('users', 'users.id', '=', 'pedidos.user_id')
            ->select('pedidos.id', 'pedidos.estado', 'pedidos.fecha', 'pedidos.numero_guia', 'users.name as cliente')
            ->orderBy('pedidos.fecha', 'desc') 
            ->orderBy('pedidos.id', 'desc')  
            ->paginate(10);

        return view('admin.home', ['pedidos' => $pedidos]);
    }
    public function dashboard(Request $request)
    {
        $estado = $request->get('estado');
        $desde  = $request->get('desde');          
        $hasta  = $request->get('hasta');           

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
    $pedido = Pedido::with(['items.producto.imagenes'])->findOrFail($id);

    $productos = $pedido->items->map(function ($item) {
        $p = $item->producto;

        $nombre      = $item->nombre ?? ($p->nombre ?? 'Sin nombre');
        $descripcion = $item->descripcion ?? ($p->descripcion ?? '-');

        // 1) Toma la ruta candidata (del accessor o placeholder)
        $candidata = $p ? ($p->imagen_principal_url ?? null) : null; // p.ej. "/storage/img/..jpg" o "img/..jpg"

        // 2) Si viene absoluta http(s), úsala tal cual
        if ($candidata && preg_match('#^https?://#i', $candidata)) {
            $srcFinal = $candidata;
        } else {
            // 3) Normaliza a ruta relativa para usar asset()
            $rel = $candidata ? ltrim($candidata, '/') : null;           // quita "/" inicial
            $rel = $rel ?: 'img/default.png';                            // fallback
            $srcFinal = asset($rel);                                     // igual que en catálogo
        }

        return (object) [
            'nombre'       => $nombre,
            'descripcion'  => $descripcion,
            'cantidad'     => $item->cantidad,
            'imagen_src'   => $srcFinal,   // <- manda la URL final lista
        ];
    });

    // si sigues extendiendo admin.home, necesitas $pedidos:
    $pedidos = \DB::table('pedidos')
        ->join('users','users.id','=','pedidos.user_id')
        ->select('pedidos.id','pedidos.estado','pedidos.fecha','pedidos.numero_guia','users.name as cliente')
        ->orderBy('pedidos.fecha','desc')->orderBy('pedidos.id','desc')
        ->paginate(10);

    return view('admin.item', [
        'productos'    => $productos,
        'pedidoId'     => $pedido->id,
        'pedidoTitulo' => "Pedido #{$pedido->id}",
        'pedidos'      => $pedidos,
    ]);
}

    public function seguimiento(Request $request)
{
    $pedido_id = $request->pedido_id;
    $estadoNuevo = $request->estado;

    $pedido = Pedido::with('items', 'user')->findOrFail($pedido_id);
    $estadoAnterior = $pedido->estado;

    $pedido->estado = $estadoNuevo;

    if ($estadoNuevo == 'enviado') {
        $pedido->numero_guia = $request->numero_guia;
    } else {
        $pedido->numero_guia = null;
    }

    DB::transaction(function () use ($pedido, $estadoAnterior) {
        if ($pedido->estado === 'cancelado' && $estadoAnterior !== 'cancelado') {
            foreach ($pedido->items as $item) {
                Producto::where('id', $item->producto_id)->increment('stock', $item->cantidad);
            }
        }
        $pedido->save();
    });
    
    $this->enviarNotificacionEstado($pedido);
    
    $pedidos = DB::table('pedidos')
        ->join('users', 'users.id', '=', 'pedidos.user_id')
        ->select('pedidos.id', 'pedidos.estado', 'pedidos.fecha', 'pedidos.numero_guia', 'users.name as cliente')
        ->paginate(10);

    return view('admin.home', compact('pedidos'))
        ->with('success', 'Estado actualizado correctamente');
}
protected function enviarNotificacionEstado(Pedido $pedido)
{
    $usuarioEmail = $pedido->user->email;

    // Generamos la tabla de productos
    $tablaProductos = '<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse;">';
    $tablaProductos .= '<tr><th>Nombre</th><th>Descripcion</th><th>Cantidad</th></tr>';

    foreach ($pedido->items as $item) {
        $nombre = $item->nombre ?? ($item->producto->nombre ?? 'Sin nombre');
        $descripcion = $item->descripcion ?? ($item->producto->descripcion ?? '-');
        $cantidad = $item->cantidad;

        $tablaProductos .= "<tr>
            <td>{$nombre}</td>
            <td>{$descripcion}</td>
            <td>{$cantidad}</td>
        </tr>";
    }

    $tablaProductos .= '</table>';

    // Enviamos el correo
    Mail::html("
        <p>Hola <strong>{$pedido->user->name}</strong>,</p>
        <p>Tu pedido #{$pedido->id} ha cambiado de estado a: <strong>{$pedido->estado}</strong>.</p>
        ".($pedido->numero_guia ? "<p>Número de guía: <strong>{$pedido->numero_guia}</strong></p>" : "")."
        <p>Detalle de productos:</p>
        {$tablaProductos}
        <p>Gracias por tu preferencia.</p>
    ", function($message) use ($usuarioEmail, $pedido) {
        $message->to($usuarioEmail)
                ->subject("Actualización de estado de tu pedido #{$pedido->id}");
    });
}
public function ticketPdf($id)
{
    $pedido = Pedido::with('items', 'user')->findOrFail($id);

    $pdf = Pdf::loadView('admin.ticket', [
        'pedido' => $pedido
    ])->setPaper('a6', 'portrait'); // tamaño ticket

    return $pdf->download("ticket_pedido_{$pedido->id}.pdf");
}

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
        if ($opc == 'fecha') {
            $query->whereDate('pedidos.fecha', $valor);
        } elseif ($opc == 'estado') {
            $query->where('pedidos.estado', $valor);
        } elseif ($opc == 'cliente') {
            $query->where('users.name', 'like', "%{$valor}%");
        }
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
        // Si quisieras persistirlo por usuario, hazlo aqu铆.
        // Por ahora s贸lo devolvemos OK y el front guarda el timestamp.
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