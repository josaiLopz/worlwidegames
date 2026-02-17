<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CodigoPromocional extends Model
{
    //
    protected $fillable = [
        'codigo',
        'descuento',
        'fecha_ini',
        'fecha_fin',
    ];

    public function productos()
{
    return $this->belongsToMany(Producto::class, 'codigo_producto');
}

}
