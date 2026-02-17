<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Imagen extends Model
{
    //
    protected $fillable = [
        'ruta', 'descripcion','producto_id',
    ];
        public function producto()

    {
        return $this->belongsTo(\App\Models\Producto::class);
    }
}
