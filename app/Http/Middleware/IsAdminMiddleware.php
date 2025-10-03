<?php

namespace App\Http\Middleware;

use Closure; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // return $next($request);
        if(Auth::guest() || !Auth::user()->isAdmin())
            return redirect('/',301)->with('Message', 'Necesitas ser administrador para ver esta página');
        return $next($request);
    }
}
