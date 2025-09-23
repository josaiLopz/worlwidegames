<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Reporte de Pedidos</title>
  <style>
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; }
    h2 { margin: 0 0 10px; }
    .small { color: #777; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #ccc; padding: 6px 8px; }
    th { background: #f2f2f2; }
  </style>
</head>
<body>
  <h2>Reporte de Pedidos</h2>
  <div class="small">
    @if($estado) Estatus: <strong>{{ ucfirst($estado) }}</strong> &nbsp; @endif
    @if($desde) Desde: <strong>{{ $desde }}</strong> &nbsp; @endif
    @if($hasta) Hasta: <strong>{{ $hasta }}</strong> @endif
  </div>
  <br>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Estatus</th>
        <th>Fecha</th>
        <th>Núm. Guía</th>
        <th>Cliente</th>
      </tr>
    </thead>
    <tbody>
      @forelse($pedidos as $p)
      <tr>
        <td>{{ $p->id }}</td>
        <td>{{ ucfirst($p->estado) }}</td>
        <td>{{ \Carbon\Carbon::parse($p->fecha)->format('Y-m-d H:i') }}</td>
        <td>{{ $p->numero_guia ?? '—' }}</td>
        <td>{{ $p->cliente }}</td>
      </tr>
      @empty
      <tr><td colspan="5">Sin datos</td></tr>
      @endforelse
    </tbody>
  </table>
</body>
</html>
