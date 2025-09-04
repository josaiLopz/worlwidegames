<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estado extends Model
{
    //
    protected $fillable = [
        'nombre',
    ];
    public function perfils(){
        return $this->hasMany('App\Models\Perfil');
    }
}
