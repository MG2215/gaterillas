@extends('administrador.layouts.app')

@section('title', 'Dashboard ERP')

@push('head')
<style>
    .kpi-card { border: none; border-radius: 16px; transition: transform .15s; }
    .kpi-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.08); }
    .kpi-icon { width: 52px; height: 52px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
    .module-badge { font-size: .7rem; padding: 3px 10px; border-radius: 999px; font-weight: 700; letter-spacing: .05em; }
    .section-title { font-size: .7rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; color: #9ca3af; margin-bottom: .75rem; }
    .erp-nivel-bar { height: 10px; border-radius: 999px; }
</style>
@endpush

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-cpu me-2 text-primary"></i>Dashboard ERP</h4>
        <p class="text-muted small mb-0">Planificación de Recursos Empresariales · CRM + SCM integrados</p>
    </div>
    <div class="d-flex gap-2">
        <span class="module-badge bg-primary bg-opacity-10 text-primary">CRM</span>
        <span class="module-badge bg-success bg-opacity-10 text-success">SCM</span>
        <span class="module-badge bg-warning bg-opacity-10 text-warning">ERP</span>
    </div>
</div>

{{-- ── ALERTAS ── --}}
@if(session('success'))
    <div class="alert alert-success rounded-4 d-flex align-items-center gap-2">
        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger rounded-4 d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
    </div>
@endif

{{-- ── KPIs ROW 1 ── --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card kpi-card shadow-sm p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="kpi-icon bg-success bg-opacity-10 text-success"><i class="bi bi-cash-stack"></i></div>
                <div>
                    <div class="text-muted small">Ventas totales</div>
                    <div class="fw-bold fs-5">${{ number_format($ventasTotales, 2) }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card kpi-card shadow-sm p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="kpi-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-briefcase-fill"></i></div>
                <div>
                    <div class="text-muted small">Órdenes procesadas</div>
                    <div class="fw-bold fs-5">{{ $ordenesProcesadas }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card kpi-card shadow-sm p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="kpi-icon bg-info bg-opacity-10 text-info"><i class="bi bi-people-fill"></i></div>
                <div>
                    <div class="text-muted small">Clientes activos</div>
                    <div class="fw-bold fs-5">{{ $clientesActivos }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card kpi-card shadow-sm p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="kpi-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-bag-check-fill"></i></div>
                <div>
                    <div class="text-muted small">Productos vendidos</div>
                    <div class="fw-bold fs-5">{{ number_format($productosVendidos) }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── KPIs ROW 2 (inventario + órdenes) ── --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card kpi-card shadow-sm p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="kpi-icon bg-secondary bg-opacity-10 text-secondary"><i class="bi bi-box-seam-fill"></i></div>
                <div>
                    <div class="text-muted small">Inventario disponible</div>
                    <div class="fw-bold fs-5">{{ number_format($inventarioTotal) }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card kpi-card shadow-sm p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="kpi-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-exclamation-triangle-fill"></i></div>
                <div>
                    <div class="text-muted small">Inventario crítico</div>
                    <div class="fw-bold fs-5 {{ $inventarioCritico > 0 ? 'text-danger' : 'text-success' }}">
                        {{ $inventarioCritico }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card kpi-card shadow-sm p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="kpi-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-clock-fill"></i></div>
                <div>
                    <div class="text-muted small">Órdenes pendientes</div>
                    <div class="fw-bold fs-5">{{ $ordenesPendientes }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card kpi-card shadow-sm p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="kpi-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-list-check"></i></div>
                <div>
                    <div class="text-muted small">Total órdenes</div>
                    <div class="fw-bold fs-5">{{ $totalOrdenes }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── GRÁFICAS ── --}}
<div class="row g-3 mb-4">
    {{-- Gráfica de ventas ──────────────────────────────────── --}}
    <div class="col-lg-8">
        <div class="card shadow-sm rounded-4 p-3 h-100">
            <div class="section-title">Ventas · últimos 7 días</div>
            <canvas id="chartVentas" height="120"></canvas>
        </div>
    </div>
    {{-- Gráfica de órdenes ─────────────────────────────────── --}}
    <div class="col-lg-4">
        <div class="card shadow-sm rounded-4 p-3 h-100">
            <div class="section-title">Órdenes por día</div>
            <canvas id="chartOrdenes" height="120"></canvas>
        </div>
    </div>
</div>

{{-- ── NIVEL ERP + TOP CLIENTES + ÚLTIMAS ÓRDENES ── --}}
<div class="row g-3 mb-4">
    {{-- Nivel ERP ──────────────────────────────────────────── --}}
    <div class="col-lg-4">
        <div class="card shadow-sm rounded-4 p-4 h-100">
            <div class="section-title">Nivel de madurez ERP</div>
            <div class="text-center mb-3">
                <span class="badge bg-{{ $estadoERP->color() }} fs-6 px-4 py-2 rounded-pill">
                    {{ $estadoERP->nivel }}
                </span>
            </div>
            <div class="progress mb-3" style="height:12px;border-radius:999px;">
                <div class="progress-bar bg-{{ $estadoERP->color() }}"
                     style="width:{{ $estadoERP->porcentaje() }}%;border-radius:999px;">
                </div>
            </div>
            <p class="text-muted small mb-3">{{ $estadoERP->descripcion() }}</p>
            <a href="{{ route('admin.erp.estado') }}" class="btn btn-sm btn-outline-primary rounded-pill w-100">
                <i class="bi bi-sliders me-1"></i>Gestionar nivel
            </a>
        </div>
    </div>

    {{-- Top clientes ───────────────────────────────────────── --}}
    <div class="col-lg-4">
        <div class="card shadow-sm rounded-4 p-4 h-100">
            <div class="section-title">Top clientes ERP</div>
            @forelse($topClientes as $tc)
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center"
                             style="width:34px;height:34px;font-weight:700;font-size:.85rem;">
                            {{ strtoupper(substr($tc->cliente->name ?? '?', 0, 2)) }}
                        </div>
                        <div>
                            <div class="fw-semibold small">{{ $tc->cliente->name ?? '—' }}</div>
                            <div class="text-muted" style="font-size:.72rem;">{{ $tc->total_ordenes }} órdenes</div>
                        </div>
                    </div>
                    <span class="fw-bold text-success small">${{ number_format($tc->total_ventas, 2) }}</span>
                </div>
            @empty
                <p class="text-muted small text-center mt-3">Sin órdenes completadas aún.</p>
            @endforelse
        </div>
    </div>

    {{-- Últimas órdenes ────────────────────────────────────── --}}
    <div class="col-lg-4">
        <div class="card shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="section-title mb-0">Últimas órdenes</div>
                <a href="{{ route('admin.erp.ordenes.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill" style="font-size:.75rem;">
                    Ver todas
                </a>
            </div>
            @forelse($ultimasOrdenes as $o)
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div>
                        <a href="{{ route('admin.erp.ordenes.show', $o) }}" class="fw-semibold small text-decoration-none text-dark">
                            #{{ $o->id }} – {{ $o->cliente->name ?? '—' }}
                        </a>
                        <div class="text-muted" style="font-size:.72rem;">{{ $o->created_at->diffForHumans() }}</div>
                    </div>
                    <span class="badge rounded-pill" style="
                        @switch($o->estado)
                            @case('pendiente')  background:#fff3cd;color:#856404; @break
                            @case('procesando') background:#cff4fc;color:#055160; @break
                            @case('completado') background:#d1e7dd;color:#0f5132; @break
                            @case('cancelado')  background:#f8d7da;color:#842029; @break
                            @default            background:#e2e3e5;color:#41464b;
                        @endswitch
                    ">{{ ucfirst($o->estado) }}</span>
                </div>
            @empty
                <p class="text-muted small text-center mt-3">Sin órdenes registradas.</p>
            @endforelse
        </div>
    </div>
</div>

{{-- ── ACCESOS RÁPIDOS ── --}}
<div class="card shadow-sm rounded-4 p-4">
    <div class="section-title">Accesos rápidos</div>
    <div class="row g-2">
        <div class="col-6 col-md-3">
            <a href="{{ route('admin.erp.ordenes.create') }}" class="btn btn-primary rounded-4 w-100">
                <i class="bi bi-plus-circle me-1"></i> Nueva orden
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('admin.erp.ordenes.index') }}" class="btn btn-outline-primary rounded-4 w-100">
                <i class="bi bi-briefcase me-1"></i> Todas las órdenes
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('admin.erp.estado') }}" class="btn btn-outline-secondary rounded-4 w-100">
                <i class="bi bi-graph-up-arrow me-1"></i> Nivel ERP
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('admin.reportes.index') }}" class="btn btn-outline-dark rounded-4 w-100">
                <i class="bi bi-bar-chart-line me-1"></i> Reportes SCM/CRM
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    var erpLabels  = @json($labelsChart);
    var erpVentas  = @json($ventasChart);
    var erpOrdenes = @json($ordenesChart);

    function initErpCharts() {
        var canvasVentas  = document.getElementById('chartVentas');
        var canvasOrdenes = document.getElementById('chartOrdenes');

        if (!canvasVentas || !canvasOrdenes) return;

        new Chart(canvasVentas.getContext('2d'), {
            type: 'line',
            data: {
                labels: erpLabels,
                datasets: [{
                    label: 'Ventas ($)',
                    data: erpVentas,
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13,110,253,.08)',
                    borderWidth: 2.5,
                    tension: .4,
                    fill: true,
                    pointBackgroundColor: '#0d6efd',
                    pointRadius: 4,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f0f0f0' } },
                    x: { grid: { display: false } }
                }
            }
        });

        new Chart(canvasOrdenes.getContext('2d'), {
            type: 'bar',
            data: {
                labels: erpLabels,
                datasets: [{
                    label: 'Órdenes',
                    data: erpOrdenes,
                    backgroundColor: 'rgba(25,135,84,.75)',
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f0f0f0' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initErpCharts);
    } else {
        initErpCharts();
    }
})();
</script>
@endpush
