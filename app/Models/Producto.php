<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\imagen;

class Producto extends Model
{
    protected $fillable = [
        'nombre', 'descripcion', 'precio', 
    ];

    public function imagenes(){
        return $this->hasMany('App\Models\Imagen');
    }
}
