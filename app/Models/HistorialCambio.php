<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HistorialCambio extends Model
{
    use HasFactory;

    protected $table = 'historial_cambios';

    protected $fillable = [
        'user_id',
        'tabla',
        'registro_id',
        'accion',
        'valores_anteriores',
        'valores_nuevos'
    ];

    protected $casts = [
        'valores_anteriores' => 'array',
        'valores_nuevos' => 'array'
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
