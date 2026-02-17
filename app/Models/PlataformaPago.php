<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlataformaPago extends Model
{
    //
    // Protected $fillable = [
    //     'nombre',
    //     'imagen',
    // ];
        protected $table = 'plataforma_pagos';
    protected $fillable = ['nombre'];

    public function cuentas()
    {
        return $this->hasMany(CuentaReceptora::class, 'plataforma_pago_id');
    }
}
