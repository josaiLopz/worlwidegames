<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PayPalService;
use App\Models\Carrito;
use App\Models\Producto;
use App\Models\Pedido;
use App\Models\ItemPedido;
use App\Models\CuentaReceptora;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    //
     public function pay(Request $request)
    {
        $usuario = Auth::user();
        $carrito = $usuario->carrito;

        if (!$carrito || $carrito->productos->isEmpty()) {
            return redirect()->route('carrito.mostrar')->withErrors('El carrito est¨¢ vac¨ªo.');
        }

        // Suponiendo que es un pago por un solo producto. Si hay varios, hay que iterar.
        $producto = $carrito->productos->first();

        if (!$producto->cuenta_receptora_id) {
            return redirect()->route('carrito.mostrar')
                ->withErrors('Este producto no tiene una cuenta receptora asignada.');
        }

        // Obtenemos la cuenta de PayPal
        $cuenta = $producto->cuentaReceptora; // relaci¨®n definida en Producto model

        if (!$cuenta || !$cuenta->paypal_client_id || !$cuenta->paypal_secret) {
            return redirect()->route('carrito.mostrar')
                ->withErrors('La cuenta de PayPal asociada al producto no tiene credenciales configuradas.');
        }

        $total = session()->get('total') ?? 0;
        if ($total <= 0) {
            return redirect()->route('carrito.mostrar')->withErrors('El total del carrito es inv¨¢lido.');
        }

        // Inicializamos PayPalService con credenciales de la cuenta
        $paypalService = new PayPalService($cuenta->paypal_client_id, $cuenta->paypal_secret);

        try {
            $order = json_decode($paypalService->createOrder($total, 'MXN'));
        } catch (\Throwable $e) {
            return redirect()->route('carrito.mostrar')
                ->withErrors('Error al crear la orden en PayPal: ' . $e->getMessage());
        }

        if (!isset($order->id)) {
            return redirect()->route('carrito.mostrar')
                ->withErrors('No se pudo generar la orden de pago.');
        }

        session()->put('approvalId', $order->id);

        // Mandamos al checkout view pasando el client_id din¨¢mico
        return view('paypal.checkout', [
            'orderId' => $order->id,
            'total'   => $total,
            'clientId'=> $cuenta->paypal_client_id
        ]);
    }

   public function approval()
{
    if (!session()->has('approvalId')) {
        return redirect()->route('carrito.mostrar')
            ->withErrors('No hay pago pendiente por aprobar.');
    }

    $usuario = Auth::user();
    $carrito = $usuario->carrito;

    // Tomamos el primer producto como ejemplo (si hay varios, deber¨ªas iterar)
    $producto = $carrito->productos->first();
    $cuenta   = $producto->cuentaReceptora;

    if (!$cuenta || !$cuenta->paypal_client_id || !$cuenta->paypal_secret) {
        return redirect()->route('carrito.mostrar')
            ->withErrors('La cuenta de PayPal asociada al producto no tiene credenciales configuradas.');
    }

    $approvalId = session()->get('approvalId');

    // Inicializamos PayPalService con credenciales din¨¢micas
    $paymentPlatform = new PayPalService($cuenta->paypal_client_id, $cuenta->paypal_secret);

    $payment = json_decode($paymentPlatform->capturePayment($approvalId));

    $name     = $payment->payer->name->given_name ?? 'Cliente';
    $amount   = $payment->purchase_units[0]->payments->captures[0]->amount->value ?? null;
    $currency = $payment->purchase_units[0]->payments->captures[0]->amount->currency_code ?? 'MXN';

    try {
        DB::transaction(function () use ($usuario, $carrito) {

            $pedido = new Pedido();
            $pedido->estado = 'Pagado';
            $pedido->fecha  = now();
            $usuario->pedidos()->save($pedido);

            foreach ($carrito->productos as $producto) {
                $p    = Producto::lockForUpdate()->findOrFail($producto->id);
                $cant = (int) $producto->pivot->cantidad;

                if ((int)($p->stock ?? 0) < $cant) {
                    throw ValidationException::withMessages([
                        'stock' => "No hay suficiente stock para {$p->nombre}. Disponible: {$p->stock}, requerido: {$cant}",
                    ]);
                }

                $p->decrement('stock', $cant);

                $item = new ItemPedido();
                $item->nombre       = $p->nombre;
                $item->descripcion  = $p->descripcion;
                $item->precio       = $p->precio;
                $item->cantidad     = $cant;
                $item->producto_id  = $p->id;
                $pedido->items()->save($item);

                $carrito->productos()->detach($p->id);
            }
        });
    } catch (ValidationException $ve) {
        return redirect()->route('carrito.mostrar')->withErrors($ve->errors());
    } catch (\Throwable $e) {
        report($e);
        return redirect()->route('carrito.mostrar')
            ->withErrors('Ocurri¨® un error al generar el pedido. No se aplicaron cargos adicionales.');
    }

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
