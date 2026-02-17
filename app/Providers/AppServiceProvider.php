<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\FooterBlock;
use App\Models\Producto;
use App\Models\Categoria;
use Carbon\Carbon; 
use App\Models\CuentaReceptora;
use App\Observers\HistorialObserver;
use App\Models\PlataformaPago;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
         Carbon::setLocale('es');
        Producto::observe(HistorialObserver::class);
        Categoria::observe(HistorialObserver::class);
        CuentaReceptora::observe(HistorialObserver::class);
        PlataformaPago::observe(HistorialObserver::class);
        FooterBlock::observe(HistorialObserver::class);
        
        $footer = FooterBlock::first();

        // Si el content es JSON, decodificar
        if ($footer) {
            if (is_string($footer->content)) {
                $footer->content = json_decode($footer->content, true) ?? [];
            } elseif (!is_array($footer->content)) {
                $footer->content = [];
            }
        }
    
        View::share('footer', $footer);
    }
}
