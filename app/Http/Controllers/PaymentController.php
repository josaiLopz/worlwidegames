<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PayPalService;
use App\Models\Carrito;
use App\Models\Producto;
use App\Models\Pedido;
use App\Models\ItemPedido;
use Illuminate\Support\Facades\Auth;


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
        if(session()->has('approvalId')){
            $paymentPlatform = new PaypalService();
            $approvalId=session()->get('approvalId');
            $payment = json_decode($paymentPlatform->capturePayment($approvalId));
            $name= $payment->payer->name->given_name;
            $payment = $payment->purchase_units[0]->payments->captures[0]->amount;
            $amount=$payment->value;
            $currency = $payment->currency_code;

            $usuario = Auth::user();
            $pedido = new Pedido();
            
            $usuario->pedidos()->save($pedido);

            $carrito = $usuario->carrito;
            foreach($carrito->productos as $producto)
            {
                $item = new ItemPedido();
                $item->nombre = $producto->nombre;
                $item->descripcion = $producto->descripcion;
                $item->precio = $producto->precio;
                $item->cantidad = $producto->pivot->cantidad;
                $item->producto_id = $producto->id;
                $pedido->items()->save($item);
                $carrito->productos()->detach($producto->id);
            }
              return view('approval')
            ->with(['name'=>$name, 'amount'=>$amount,'currency'=>$currency]);
        }
        }

    public function cancelled()
    {
        $usuario = Auth::user();
        $carrito = $usuario->carrito;
        return redirect()->route('carrito.mostrar')->with(['productos' => $carrito->productos ]);
    }   
}
