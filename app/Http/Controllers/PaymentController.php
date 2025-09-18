<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PayPalService;
use App\Models\Carrito;
use App\Models\Producto;
use App\Models\Pedido;
use App\Models\ItemPedido;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    //
    public function pay(Request $request)
    {
        $paymentPlatform = new PaypalService();
        $total = session()->get('total');

        $order = json_decode($paymentPlatform->createOrder($total, 'MXN'));
        session()->put('approvalId', $order->id);
        $orderLinks = collect($order->links);

        $approve = $orderLinks->where('rel', 'approve')->first();

        return redirect($approve->href);
    }

    public function approval()
    {
        // Asegura que vienes de PayPal
        if (!session()->has('approvalId')) {
            return redirect()->route('carrito.mostrar')
                ->withErrors('No hay pago pendiente por aprobar.');
        }
    
        $usuario = Auth::user();
        $carrito = $usuario->carrito;
    
        // 1) PRE-CHECK de stock (antes de capturar el pago)
        $faltantes = [];
        foreach ($carrito->productos as $producto) {
            $p = Producto::find($producto->id);
            $cant = (int) $producto->pivot->cantidad;
            $disp = (int) ($p->stock ?? 0);
    
            if (!$p || $disp < $cant) {
                $faltantes[] = "{$producto->nombre}: disponible {$disp}, requerido {$cant}";
            }
        }
    
        if (!empty($faltantes)) {
            // No capturamos nada. Mandamos mensaje y regresamos al carrito.
            return redirect()->route('carrito.mostrar')
                ->withErrors(['stock' => 'Stock insuficiente: ' . implode(' | ', $faltantes)]);
        }
    
        // 2) Capturar pago en PayPal (igual que tu código original)
        $paymentPlatform = new PaypalService();
        $approvalId = session()->get('approvalId');
        $payment = json_decode($paymentPlatform->capturePayment($approvalId));
    
        $name    = $payment->payer->name->given_name ?? 'Cliente';
        $amount  = $payment->purchase_units[0]->payments->captures[0]->amount->value ?? null;
        $currency= $payment->purchase_units[0]->payments->captures[0]->amount->currency_code ?? 'MXN';
    
        // 3) Crear pedido + descontar stock con bloqueo y verificación final
        try {
            DB::transaction(function () use ($usuario) {
    
                $pedido = new Pedido();
                $pedido->estado = 'Pagado';
                $pedido->fecha  = now();
                $usuario->pedidos()->save($pedido);
    
                $carrito = $usuario->carrito;
    
                foreach ($carrito->productos as $producto) {
                    $p    = Producto::lockForUpdate()->findOrFail($producto->id);
                    $cant = (int) $producto->pivot->cantidad;
    
                    // Re-chequeo bajo bloqueo por si alguien compró en medio
                    if ((int)($p->stock ?? 0) < $cant) {
                        throw ValidationException::withMessages([
                            'stock' => "No hay suficiente stock para {$p->nombre}. Disponible: {$p->stock}, requerido: {$cant}",
                        ]);
                    }
    
                    // Descontar existencias
                    $p->decrement('stock', $cant);
    
                    // Guardar item (snapshot)
                    $item = new ItemPedido();
                    $item->nombre       = $p->nombre;
                    $item->descripcion  = $p->descripcion;
                    $item->precio       = $p->precio;
                    $item->cantidad     = $cant;
                    $item->producto_id  = $p->id;
                    $pedido->items()->save($item);
    
                    // Quitar del carrito
                    $carrito->productos()->detach($p->id);
                }
            });
        } catch (ValidationException $ve) {
            // Si falló stock en el segundo chequeo, regresa con el mensaje claro.
            return redirect()->route('carrito.mostrar')->withErrors($ve->errors());
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('carrito.mostrar')
                ->withErrors('Ocurrió un error al generar el pedido. No se aplicaron cargos adicionales.');
        }
    
        // 4) Limpieza y vista final (igual que tu flujo original)
        session()->forget('approvalId');
    
        return view('approval')->with([
            'name'     => $name,
            'amount'   => $amount,
            'currency' => $currency
        ]);
    }
    public function cancelled()
    {
        $usuario = Auth::user();
        $carrito = $usuario->carrito;
        return redirect()->route('carrito.mostrar')->with(['productos' => $carrito->productos ]);
    }   
}
