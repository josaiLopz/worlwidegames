<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\HistorialCambio;

class HistorialController extends Controller
{
    public function index()
    {
        $historial = HistorialCambio::with('usuario')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.historial.index', compact('historial'));
    }
}
