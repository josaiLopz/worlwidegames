@extends('admin.admin')

@section('content')
<div class="container-fluid">

  {{-- ===== Filtros ===== --}}
  <div class="card shadow-sm mb-4 filter-card" style="position:sticky; top:3.5rem; z-index:10;">
    <div class="card-body py-3">
      <form method="GET" action="{{ route('admin.pedido.dashboard') }}">
        <div class="form-row align-items-end">
          <div class="form-group col-md-3">
            <label class="mb-1 text-muted">Estatus</label>
            <select name="estado" class="form-control">
              <option value="">— Todos —</option>
              @foreach (['Pagado','enviado','cancelado','Pendiente_Pago','Facturado'] as $opt)
                <option value="{{ $opt }}" {{ $opt==($f_estado ?? '') ? 'selected' : '' }}>
                  {{ ucfirst(str_replace('_',' ',$opt)) }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="form-group col-md-2">
            <label class="mb-1 text-muted">Desde</label>
            <input type="date" name="desde" value="{{ $f_desde }}" class="form-control">
          </div>
          <div class="form-group col-md-2">
            <label class="mb-1 text-muted">Hasta</label>
            <input type="date" name="hasta" value="{{ $f_hasta }}" class="form-control">
          </div>
          <div class="form-group col-md-5 d-flex">
            <div class="btn-toolbar ml-auto mt-2 mt-md-0" role="toolbar">
              <div class="btn-group mr-2" role="group">
                <button class="btn btn-primary">
                  <i class="bi bi-funnel mr-1"></i> Filtrar
                </button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.pedido.dashboard') }}">
                  <i class="bi bi-x-circle mr-1"></i> Limpiar
                </a>
              </div>
              <div class="btn-group" role="group">
                <a class="btn btn-danger"
                   href="{{ route('admin.pedidos.export.pdf', request()->query()) }}">
                   <i class="bi bi-file-earmark-pdf mr-1"></i> Exportar PDF
                </a>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>

  {{-- ===== KPIs por estatus ===== --}}
  @php
    $map = collect($estadoLabels ?? [])->combine($estadoValues ?? []);
    $badgeMap = [
      'Pagado' => 'success',
      'enviado' => 'info',
      'cancelado' => 'secondary',
      'Pendiente_Pago' => 'warning',
      'Facturado' => 'primary',
    ];
  @endphp

  <div class="row mb-3">
    @forelse ($map as $label => $value)
      <div class="col-sm-6 col-md-4 col-lg-3 mb-3">
        <div class="card kpi-card h-100 shadow-sm border-0">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <span class="badge badge-{{ $badgeMap[$label] ?? 'light' }} mr-2" style="min-width:90px;">
                {{ ucfirst(str_replace('_',' ',$label)) }}
              </span>
              <div class="display-4 mb-0">{{ $value }}</div>
            </div>
          </div>
        </div>
      </div>
    @empty
      <div class="col-12">
        <div class="alert alert-light border text-muted mb-3">
          <i class="bi bi-info-circle mr-1"></i> Sin datos para los filtros.
        </div>
      </div>
    @endforelse
  </div>

  {{-- ===== Top producto + Doughnut ===== --}}
  <div class="row mb-4">
    <div class="col-md-6 mb-3">
      <div class="card shadow-sm h-100 border-0">
        <div class="card-body">
          <h5 class="card-title d-flex align-items-center">
            <i class="bi bi-trophy mr-2 text-warning"></i> Producto más vendido
          </h5>
          @if($topProducto)
            <div class="h5 mb-1">{{ $topProducto->nombre }}</div>
            <div class="text-muted">
              <span class="mr-3"><i class="bi bi-box-seam mr-1"></i> Unidades: <strong>{{ number_format($topProducto->unidades) }}</strong></span>
              <span><i class="bi bi-cash-coin mr-1"></i> Ingresos: <strong>${{ number_format($topProducto->ingresos, 2) }}</strong></span>
            </div>
          @else
            <div class="text-muted">No hay datos con los filtros seleccionados.</div>
          @endif
        </div>
      </div>
    </div>

    <div class="col-md-6 mb-3">
      <div class="card shadow-sm h-100 border-0">
        <div class="card-body">
          <h5 class="card-title d-flex align-items-center">
            <i class="bi bi-pie-chart mr-2 text-primary"></i> Distribución por estatus
          </h5>
          <div style="height:280px">
            <canvas id="chartEstatus"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ===== Línea temporal ===== --}}
  <div class="row mb-4">
    <div class="col-12">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title d-flex align-items-center">
            <i class="bi bi-graph-up mr-2 text-success"></i>
            Pedidos por día @if($f_estado) <small class="text-muted ml-1">({{ $f_estado }})</small>@endif
          </h5>
          <div style="height:320px">
            <canvas id="chartLinea"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ===== Tabla ===== --}}
  <div class="card shadow-sm border-0">
    <div class="card-body">
      <div class="d-flex align-items-center mb-2">
        <h5 class="card-title mb-0"><i class="bi bi-list-ul mr-2 text-secondary"></i> Pedidos</h5>
        <span class="ml-auto text-muted small">
          Mostrando {{ $pedidos->firstItem() ?? 0 }}–{{ $pedidos->lastItem() ?? 0 }} de {{ $pedidos->total() ?? 0 }}
        </span>
      </div>

      <div class="table-responsive">
        <table class="table table-hover table-nowrap align-middle mb-0">
          <thead class="thead-light">
            <tr>
              <th style="width:90px;">ID</th>
              <th>Estatus</th>
              <th>Fecha</th>
              <th>Núm. Guía</th>
              <th>Cliente</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($pedidos as $p)
              @php
                $b = $badgeMap[$p->estado] ?? 'light';
              @endphp
              <tr>
                <td class="font-weight-bold">#{{ $p->id }}</td>
                <td>
                  <span class="badge badge-{{ $b }}">{{ ucfirst(str_replace('_',' ',$p->estado)) }}</span>
                </td>
                <td>{{ \Carbon\Carbon::parse($p->fecha)->format('Y-m-d H:i') }}</td>
                <td>
                  @if($p->numero_guia)
                    <span class="badge badge-outline badge-dark" style="border:1px solid #ccc;">
                      {{ $p->numero_guia }}
                    </span>
                  @else
                    <span class="text-muted">—</span>
                  @endif
                </td>
                <td>{{ $p->cliente }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center text-muted py-4">
                  <i class="bi bi-inbox mr-1"></i> Sin resultados
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      {{-- Mantener filtros en la paginación --}}
      <div class="mt-3">
        {{ $pedidos->appends(request()->query())->links() }}
      </div>
    </div>
  </div>

</div>
@endsection

@push('styles')
<style>
  .table-nowrap td, .table-nowrap th { white-space: nowrap; }
  .kpi-card .display-4 { font-size: 2.4rem; line-height: 1; }
  .filter-card { border-left: 4px solid #0d6efd; }
  .badge-outline { background: #fff; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Datos desde el controlador
  const estadoLabels = @json($estadoLabels ?? []);
  const estadoValues = @json($estadoValues ?? []);
  const lineLabels   = @json($lineLabels ?? []);
  const lineValues   = @json($lineValues ?? []);

  // Colores consistentes por estatus (opcionales y visuales)
  const colorMap = {
    'Pagado':        '#28a745',
    'enviado':       '#17a2b8',
    'cancelado':     '#6c757d',
    'Pendiente_Pago':'#ffc107',
    'Facturado':     '#007bff'
  };
  const doughnutColors = estadoLabels.map(l => colorMap[l] || '#adb5bd');

  // Doughnut por estatus
  const ctx1 = document.getElementById('chartEstatus').getContext('2d');
  new Chart(ctx1, {
    type: 'doughnut',
    data: {
      labels: estadoLabels,
      datasets: [{
        data: estadoValues,
        backgroundColor: doughnutColors,
        borderWidth: 0
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutoutPercentage: 55,
      legend: { display: true, position: 'bottom' },
      tooltips: { enabled: true }
    }
  });

  // Línea por día
  const ctx2 = document.getElementById('chartLinea').getContext('2d');
  new Chart(ctx2, {
    type: 'line',
    data: {
      labels: lineLabels,
      datasets: [{
        label: 'Pedidos',
        data: lineValues,
        borderWidth: 2,
        borderColor: '#0d6efd',
        pointRadius: 2,
        fill: false,
        lineTension: 0.25
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        xAxes: [{ gridLines: { display:false } }],
        yAxes: [{ ticks: { beginAtZero:true, precision:0 } }]
      },
      tooltips: { mode: 'index', intersect: false }
    }
  });
</script>
@endpush
