<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PedidoCreado implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $id;
    public string $cliente;
    public string $fecha;

    public function __construct(int $id, string $cliente, string $fecha)
    {
        $this->id = $id;
        $this->cliente = $cliente;
        $this->fecha = $fecha;
    }

    public function broadcastOn()
    {
        // Canal público
        return new Channel('pedidos');
    }

    public function broadcastAs()
    {
        return 'PedidoCreado';
    }
}
