<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CuentaReceptora extends Model
{
    use HasFactory;

    protected $table = 'cuentas_receptoras';

    protected $fillable = [
        'plataforma_pago_id',
        'tipo_cuenta',
        'numero_cuenta',
        'correo_paypal',
        'banco',
        'titular',
        'mp_collector_id',
        'paypal_client_id',
        'paypal_secret',
    ];

    public function plataforma()
    {
        return $this->belongsTo(PlataformaPago::class, 'plataforma_pago_id');
    }
}
