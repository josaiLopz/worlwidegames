<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perfil extends Model
{
    //
    protected $fillable = ['direccion', 'estado_id', 'ciudad', 'codigo', 'telefono'];
     
    public function estado()
    {
        return $this->belongsTo(Estado::class); 
    }

}
