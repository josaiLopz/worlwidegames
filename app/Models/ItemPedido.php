<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemPedido extends Model
{
    //
        protected $table = 'item_pedidos'; // ajusta si tu tabla se llama distinto
    protected $fillable = ['pedido_id','producto_id','cantidad','precio_unit'];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'pedido_id', 'id');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id', 'id');
    }
}
