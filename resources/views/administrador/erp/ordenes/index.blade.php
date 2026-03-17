@extends('administrador.layouts.app')

@section('title', 'Órdenes Empresariales')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-briefcase me-2 text-primary"></i>Órdenes Empresariales</h4>
        <p class="text-muted small mb-0">Gestión centralizada de operaciones ERP · 3.1</p>
    </div>
    <a href="{{ route('admin.erp.ordenes.create') }}" class="btn btn-primary rounded-pill px-4">
        <i class="bi bi-plus-circle me-1"></i> Nueva orden
    </a>
</div>

{{-- ── ALERTAS ── --}}
@if(session('success'))
    <div class="alert alert-success rounded-4">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger rounded-4">{{ session('error') }}</div>
@endif

{{-- ── FILTROS ── --}}
<div class="card shadow-sm rounded-4 p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-6">
            <label class="form-label small fw-semibold">Buscar cliente</label>
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="buscar" class="form-control rounded-end-4"
                       value="{{ request('buscar') }}" placeholder="Nombre o correo del cliente…">
            </div>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Estado</label>
            <select name="estado" class="form-select rounded-4">
                <option value="">Todos los estados</option>
                @foreach(['pendiente'=>'Pendiente','procesando'=>'Procesando','completado'=>'Completado','cancelado'=>'Cancelado'] as $val => $lbl)
                    <option value="{{ $val }}" @selected(request('estado') === $val)>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary rounded-4 flex-fill">Filtrar</button>
            <a href="{{ route('admin.erp.ordenes.index') }}" class="btn btn-outline-secondary rounded-4">
                <i class="bi bi-x"></i>
            </a>
        </div>
    </form>
</div>

{{-- ── RESUMEN POR ESTADO ── --}}
<div class="row g-2 mb-3">
    @foreach(['pendiente'=>['warning','clock'],'procesando'=>['info','arrow-repeat'],'completado'=>['success','check-circle-fill'],'cancelado'=>['danger','x-circle-fill']] as $e => [$color, $icon])
        <div class="col-6 col-md-3">
            <div class="card border-0 rounded-4 p-3" style="background:rgba(var(--bs-{{ $color }}-rgb),.08);">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-{{ $icon }} text-{{ $color }}"></i>
                    <div>
                        <div class="text-muted small">{{ ucfirst($e) }}</div>
                        <div class="fw-bold">{{ $totalesPorEstado[$e] ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

{{-- ── TABLA ── --}}
<div class="card shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">#</th>
                    <th>Cliente</th>
                    <th>Responsable</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th class="text-end">Total</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ordenes as $orden)
                    <tr>
                        <td class="ps-4 fw-bold text-muted">#{{ $orden->id }}</td>
                        <td>
                            <div class="fw-semibold">{{ $orden->cliente->name ?? '—' }}</div>
                            <div class="text-muted small">{{ $orden->cliente->email ?? '' }}</div>
                        </td>
                        <td class="text-muted small">{{ $orden->usuario->name ?? '—' }}</td>
                        <td class="text-muted small">{{ $orden->created_at->format('d M Y H:i') }}</td>
                        <td>
                            <span class="badge rounded-pill px-3" style="
                                @switch($orden->estado)
                                    @case('pendiente')  background:#fff3cd;color:#856404; @break
                                    @case('procesando') background:#cff4fc;color:#055160; @break
                                    @case('completado') background:#d1e7dd;color:#0f5132; @break
                                    @case('cancelado')  background:#f8d7da;color:#842029; @break
                                    @default            background:#e2e3e5;color:#41464b;
                                @endswitch
                            ">
                                <i class="bi {{ $orden->icono() }} me-1"></i>{{ ucfirst($orden->estado) }}
                            </span>
                        </td>
                        <td class="text-end fw-bold">${{ number_format($orden->total, 2) }}</td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('admin.erp.ordenes.show', $orden) }}"
                                   class="btn btn-sm btn-outline-primary rounded-3"
                                   title="Ver detalle">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(!in_array($orden->estado, ['completado','cancelado']))
                                    <form method="POST" action="{{ route('admin.erp.ordenes.procesar', $orden) }}">
                                        @csrf
                                        <button type="submit"
                                                class="btn btn-sm btn-success rounded-3"
                                                title="Procesar orden"
                                                onclick="return confirm('¿Procesar esta orden? Se descontará inventario y se generará el pedido automáticamente.')">
                                            <i class="bi bi-play-fill"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="bi bi-briefcase fs-2 d-block mb-2"></i>
                            No hay órdenes registradas.
                            <a href="{{ route('admin.erp.ordenes.create') }}" class="d-block mt-2">Crear primera orden</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($ordenes->hasPages())
        <div class="p-3">{{ $ordenes->links() }}</div>
    @endif
</div>
@endsection
