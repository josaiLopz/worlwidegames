<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    //
     protected $table = 'pedidos';
    public function items()
    {
        return $this->hasMany('App\Models\ItemPedido');
    }
      public function user()
    {
        return $this->belongsTo('App\Models\User', 'user_id');
    }
}
