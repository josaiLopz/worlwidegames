<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 4px; text-align: left; }
        th { background-color: #f0f0f0; }
        h2, h3 { margin: 0; text-align: center; }
    </style>
</head>
<body>
    <h2>Pedido #{{ $pedido->id }}</h2>
    <h3>{{ $pedido->user->name }}</h3>
    <p>Fecha: {{ $pedido->fecha }}</p>
    <p>Estado: <strong>{{ $pedido->estado }}</strong></p>
    @if($pedido->numero_guia)
        <p>Número de guía: <strong>{{ $pedido->numero_guia }}</strong></p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Descripción</th>
                <th>Cantidad</th>
                <th>Precio</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($pedido->items as $item)
                @php
                    $precio = $item->precio ?? ($item->producto->precio ?? 0);
                    $total += $precio * $item->cantidad;
                @endphp
                <tr>
                    <td>{{ $item->nombre ?? ($item->producto->nombre ?? 'Sin nombre') }}</td>
                    <td>{{ $item->descripcion ?? ($item->producto->descripcion ?? '-') }}</td>
                    <td>{{ $item->cantidad }}</td>
                    <td>${{ number_format($precio, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p><strong>Total:</strong> ${{ number_format($total, 2) }}</p>
    @if($pedido->descuento ?? false)
        <p><strong>Descuento aplicado:</strong> ${{ number_format($pedido->descuento, 2) }}</p>
        <p><strong>Total final:</strong> ${{ number_format($total - $pedido->descuento, 2) }}</p>
    @endif

    <p style="text-align:center; margin-top:10px;">¡Gracias por tu preferencia!www.worldwidegames.com.mx</p>
</body>
</html>
