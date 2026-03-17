@extends('administrador.layouts.app')

@section('title', 'Orden #' . $orden->id)

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.erp.ordenes.index') }}" class="btn btn-outline-secondary rounded-circle p-2">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">
            Orden Empresarial <span class="text-muted">#{{ $orden->id }}</span>
        </h4>
        <p class="text-muted small mb-0">
            Creada {{ $orden->created_at->format('d M Y H:i') }}
            · Por <strong>{{ $orden->usuario->name ?? 'Sistema' }}</strong>
        </p>
    </div>
    <span class="badge bg-{{ $orden->badgeColor() }} fs-6 px-3 py-2 rounded-pill ms-auto">
        <i class="bi {{ $orden->icono() }} me-1"></i>{{ ucfirst($orden->estado) }}
    </span>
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

<div class="row g-4">

    {{-- ── IZQUIERDA ─────────────────────────────────── --}}
    <div class="col-lg-8">

        {{-- Tabla de ítems ──────────────────────────── --}}
        <div class="card shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white rounded-top-4 border-bottom px-4 py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-bag me-2 text-success"></i>Productos de la orden</h6>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Producto</th>
                            <th class="text-center">Cant.</th>
                            <th class="text-end">Precio unit.</th>
                            <th class="text-end pe-4">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orden->items as $item)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold">{{ $item->nombre_producto }}</div>
                                    @if($item->variante)
                                        <div class="text-muted small">
                                            {{ $item->variante->producto->nombre ?? '' }}
                                        </div>
                                    @endif
                                </td>
                                <td class="text-center">{{ $item->cantidad }}</td>
                                <td class="text-end">${{ number_format($item->precio_unitario, 2) }}</td>
                                <td class="text-end pe-4 fw-bold">${{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="3" class="text-end fw-bold pe-3">Total</td>
                            <td class="text-end pe-4 fw-bold text-success fs-5">
                                ${{ number_format($orden->total, 2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- Notas ──────────────────────────────────── --}}
        @if($orden->notas)
            <div class="card shadow-sm rounded-4 p-4 mb-4">
                <h6 class="fw-bold mb-2"><i class="bi bi-chat-text me-2 text-secondary"></i>Notas internas</h6>
                <p class="text-muted mb-0">{{ $orden->notas }}</p>
            </div>
        @endif

        {{-- ── AUTOMATIZACIÓN (3.2) ─────────────────── --}}
        @if(!in_array($orden->estado, ['completado', 'cancelado']))
            <div class="card border-2 border-success rounded-4 p-4">
                <div class="d-flex align-items-start gap-3">
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                        <i class="bi bi-lightning-charge-fill fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-success mb-1">Automatización ERP — 3.2</h6>
                        <p class="text-muted small mb-3">
                            Al procesar esta orden el sistema ejecutará automáticamente:
                        </p>
                        <ul class="list-unstyled small text-muted mb-3">
                            <li><i class="bi bi-check2 text-success me-2"></i>Generar pedido en el sistema de ventas (CRM)</li>
                            <li><i class="bi bi-check2 text-success me-2"></i>Registrar ítems en <code>pedido_items</code></li>
                            <li><i class="bi bi-check2 text-success me-2"></i>Reducir stock de materias primas (SCM)</li>
                            <li><i class="bi bi-check2 text-success me-2"></i>Guardar movimiento de salida en historial</li>
                            <li><i class="bi bi-check2 text-success me-2"></i>Marcar orden como completada</li>
                        </ul>
                        <form method="POST" action="{{ route('admin.erp.ordenes.procesar', $orden) }}">
                            @csrf
                            <button type="submit"
                                    class="btn btn-success rounded-pill px-4 fw-bold"
                                    onclick="return confirm('¿Procesar orden #{{ $orden->id }}?\n\nSe ejecutará la automatización completa:\n• Registro en CRM\n• Descuento de inventario SCM\n• Historial de movimientos')">
                                <i class="bi bi-play-circle-fill me-2"></i>Procesar orden automáticamente
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <div class="card rounded-4 p-3 bg-{{ $orden->estado === 'completado' ? 'success' : 'danger' }} bg-opacity-10">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi {{ $orden->estado === 'completado' ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger' }} fs-5"></i>
                    <span class="fw-semibold">
                        {{ $orden->estado === 'completado'
                            ? 'Orden procesada — inventario y pedido actualizados automáticamente.'
                            : 'Orden cancelada — no se ejecutó automatización.' }}
                    </span>
                </div>
            </div>
        @endif
    </div>

    {{-- ── DERECHA ──────────────────────────────────── --}}
    <div class="col-lg-4">

        {{-- Info del cliente ────────────────────────── --}}
        <div class="card shadow-sm rounded-4 p-4 mb-3">
            <h6 class="fw-bold mb-3"><i class="bi bi-person-circle me-2 text-primary"></i>Cliente (CRM)</h6>
            <div class="fw-semibold">{{ $orden->cliente->name ?? '—' }}</div>
            <div class="text-muted small">{{ $orden->cliente->email ?? '' }}</div>
            <div class="text-muted small">{{ $orden->cliente->telefono ?? '' }}</div>
        </div>

        {{-- Cambiar estado ──────────────────────────── --}}
        @if($orden->estado !== 'completado')
            <div class="card shadow-sm rounded-4 p-4 mb-3">
                <h6 class="fw-bold mb-3"><i class="bi bi-sliders me-2 text-secondary"></i>Cambiar estado</h6>
                <form method="POST" action="{{ route('admin.erp.ordenes.estado', $orden) }}">
                    @csrf @method('PUT')
                    <select name="estado" class="form-select rounded-4 mb-2">
                        @foreach(['pendiente','procesando','completado','cancelado'] as $e)
                            <option value="{{ $e }}" @selected($orden->estado === $e)>
                                {{ ucfirst($e) }}
                            </option>
                        @endforeach
                    </select>
                    <button class="btn btn-outline-primary rounded-4 w-100">Actualizar estado</button>
                </form>
            </div>
        @endif

        {{-- Integración: módulos conectados ────────── --}}
        <div class="card shadow-sm rounded-4 p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-diagram-3 me-2 text-warning"></i>Integración ERP</h6>
            <div class="d-flex flex-column gap-2">
                <div class="d-flex align-items-center gap-2 p-2 rounded-3 bg-primary bg-opacity-10">
                    <i class="bi bi-people-fill text-primary"></i>
                    <div>
                        <div class="fw-semibold small">CRM</div>
                        <div class="text-muted" style="font-size:.72rem;">Cliente registrado</div>
                    </div>
                    <i class="bi bi-check-circle-fill text-success ms-auto"></i>
                </div>
                <div class="d-flex align-items-center gap-2 p-2 rounded-3 bg-success bg-opacity-10">
                    <i class="bi bi-box-seam text-success"></i>
                    <div>
                        <div class="fw-semibold small">SCM</div>
                        <div class="text-muted" style="font-size:.72rem;">
                            {{ $orden->estado === 'completado' ? 'Inventario descontado' : 'Pendiente de proceso' }}
                        </div>
                    </div>
                    <i class="bi bi-{{ $orden->estado === 'completado' ? 'check-circle-fill text-success' : 'clock text-warning' }} ms-auto"></i>
                </div>
                <div class="d-flex align-items-center gap-2 p-2 rounded-3 bg-warning bg-opacity-10">
                    <i class="bi bi-receipt text-warning"></i>
                    <div>
                        <div class="fw-semibold small">Pedido generado</div>
                        <div class="text-muted" style="font-size:.72rem;">
                            {{ $orden->estado === 'completado' ? 'Sí — vía automatización ERP' : 'Al procesar la orden' }}
                        </div>
                    </div>
                    <i class="bi bi-{{ $orden->estado === 'completado' ? 'check-circle-fill text-success' : 'clock text-warning' }} ms-auto"></i>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
