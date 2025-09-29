<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Models\imagen;

class Producto extends Model
{
    protected $fillable = [
        'nombre', 'descripcion', 'precio', 'categoria_id', 'stock'
    ];

    public function categoria(){
        return $this->belongsTo('App\Models\Categoria');
        // return $this->belongsTo(Categoria::class, 'category_id');

    }
    public function movimientos()
{
    return $this->hasMany(\App\Models\MovimientoInventario::class, 'producto_id')->latest();
}
    public function imagenes(){
        return $this->hasMany('App\Models\Imagen');
    }
    public function items()
    {
        return $this->hasMany(ItemPedido::class);
    }
     // 👉 Accessor: $producto->imagen_principal_url

}
