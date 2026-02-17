<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Models\Imagen;

class Producto extends Model
{
    protected $fillable = [
        'nombre', 'descripcion', 'precio', 'categoria_id', 'stock'
    ];

    public function categoria(){
        return $this->belongsTo('App\Models\Categoria');
        // return $this->belongsTo(Categoria::class, 'category_id');

    }
    public function cuentaReceptora()
        {
            return $this->belongsTo(CuentaReceptora::class, 'cuenta_receptora_id');
        }

    public function movimientos()
        {
            return $this->hasMany(\App\Models\MovimientoInventario::class, 'producto_id')->latest();
        }
    public function imagenes(){
        return $this->hasMany(\App\Models\Imagen::class, 'producto_id', 'id');
        }
    public function items()
        {
            return $this->hasMany(ItemPedido::class);
        }
      public function getImagenPrincipalUrlAttribute(): string
{
    $candidatos = [
        $this->imagen_url ?? null,
        $this->imagen     ?? null,
        $this->image      ?? null,
        $this->foto       ?? null,
    ];

    // Si no hay candidatos, intenta desde relación 'imagenes'
    if (!$candidatos || !array_filter($candidatos)) {
        $rel = $this->imagenes()->oldest()->value('ruta');
        $candidatos[] = $rel;
    }

    foreach ($candidatos as $c) {
        if (!$c) continue;

        // Si ya es una URL completa, la devolvemos tal cual
        if (filter_var($c, FILTER_VALIDATE_URL)) {
            return $c;
        }

        // Normaliza la ruta
        $c = ltrim($c, '/');

        // 👇 1. Si el archivo existe en /public/img/productos/
        $rutaPublic = public_path('img/productos/' . basename($c));
        if (file_exists($rutaPublic)) {
            return asset('img/productos/' . basename($c));
        }

        // 👇 2. Si existe directamente en /public/
        $rutaPublicRoot = public_path($c);
        if (file_exists($rutaPublicRoot)) {
            return asset($c);
        }

        // 👇 3. Si existe en storage/app/public/...
        $rutaStorage = storage_path('app/public/' . $c);
        if (file_exists($rutaStorage)) {
            return \Illuminate\Support\Facades\Storage::url($c);
        }
    }

    // 👇 Si no encontró nada, usa placeholder
    return asset('img/default.png');
}

    public function promociones()
        {
            return $this->belongsToMany(CodigoPromocional::class, 'codigo_producto');
        }


    public function codigosPromocionales()
        {
            return $this->belongsToMany(
                CodigoPromocional::class, 
                'codigo_producto',        
                'producto_id',           
                'codigo_promocional_id'
            );
        }

                public function precioConDescuento()
                {
                    $promo = $this->codigosPromocionales()
                                ->where('fecha_ini', '<=', now())
                                ->where('fecha_fin', '>=', now())
                                ->first();

                    if (!$promo) return $this->precio;

                    if ($promo->tipo === 'fijo') {
                        return max($this->precio - $promo->descuento, 0);
                    }

                    if ($promo->tipo === 'porcentaje') {
                        return round($this->precio * (1 - $promo->descuento / 100), 2);
                    }

                    return $this->precio;
                }
        // 👉 Accessor: $producto->imagen_principal_url
        
        
        

}
