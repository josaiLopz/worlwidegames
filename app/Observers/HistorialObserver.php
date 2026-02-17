<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use App\Models\HistorialCambio;
use Illuminate\Support\Facades\Auth;

class HistorialObserver
{
    public function created(Model $model)
    {
        $this->registrarCambio($model, 'created', null, $model->getAttributes());
    }

    public function updated(Model $model)
    {
        $this->registrarCambio($model, 'updated', $model->getOriginal(), $model->getChanges());
    }

    public function deleted(Model $model)
    {
        $this->registrarCambio($model, 'deleted', $model->getOriginal(), null);
    }

    protected function registrarCambio($model, $accion, $antes = null, $despues = null)
    {
        $tabla = $model->getTable();
        $registroId = $model->getKey();

        HistorialCambio::create([
            'user_id' => Auth::id(),
            'tabla' => $tabla,
            'registro_id' => $registroId,
            'accion' => $accion,
            'valores_anteriores' => $antes,
            'valores_nuevos' => $despues
        ]);
    }
}
