<?php $__env->startSection('title', 'Órdenes Empresariales'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-briefcase me-2 text-primary"></i>Órdenes Empresariales</h4>
        <p class="text-muted small mb-0">Gestión centralizada de operaciones ERP · 3.1</p>
    </div>
    <a href="<?php echo e(route('admin.erp.ordenes.create')); ?>" class="btn btn-primary rounded-pill px-4">
        <i class="bi bi-plus-circle me-1"></i> Nueva orden
    </a>
</div>


<?php if(session('success')): ?>
    <div class="alert alert-success rounded-4"><?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if(session('error')): ?>
    <div class="alert alert-danger rounded-4"><?php echo e(session('error')); ?></div>
<?php endif; ?>


<div class="card shadow-sm rounded-4 p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-6">
            <label class="form-label small fw-semibold">Buscar cliente</label>
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="buscar" class="form-control rounded-end-4"
                       value="<?php echo e(request('buscar')); ?>" placeholder="Nombre o correo del cliente…">
            </div>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Estado</label>
            <select name="estado" class="form-select rounded-4">
                <option value="">Todos los estados</option>
                <?php $__currentLoopData = ['pendiente'=>'Pendiente','procesando'=>'Procesando','completado'=>'Completado','cancelado'=>'Cancelado']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($val); ?>" <?php if(request('estado') === $val): echo 'selected'; endif; ?>><?php echo e($lbl); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary rounded-4 flex-fill">Filtrar</button>
            <a href="<?php echo e(route('admin.erp.ordenes.index')); ?>" class="btn btn-outline-secondary rounded-4">
                <i class="bi bi-x"></i>
            </a>
        </div>
    </form>
</div>


<div class="row g-2 mb-3">
    <?php $__currentLoopData = ['pendiente'=>['warning','clock'],'procesando'=>['info','arrow-repeat'],'completado'=>['success','check-circle-fill'],'cancelado'=>['danger','x-circle-fill']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e => [$color, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-6 col-md-3">
            <div class="card border-0 rounded-4 p-3" style="background:rgba(var(--bs-<?php echo e($color); ?>-rgb),.08);">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-<?php echo e($icon); ?> text-<?php echo e($color); ?>"></i>
                    <div>
                        <div class="text-muted small"><?php echo e(ucfirst($e)); ?></div>
                        <div class="fw-bold"><?php echo e($totalesPorEstado[$e] ?? 0); ?></div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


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
                <?php $__empty_1 = true; $__currentLoopData = $ordenes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $orden): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-4 fw-bold text-muted">#<?php echo e($orden->id); ?></td>
                        <td>
                            <div class="fw-semibold"><?php echo e($orden->cliente->name ?? '—'); ?></div>
                            <div class="text-muted small"><?php echo e($orden->cliente->email ?? ''); ?></div>
                        </td>
                        <td class="text-muted small"><?php echo e($orden->usuario->name ?? '—'); ?></td>
                        <td class="text-muted small"><?php echo e($orden->created_at->format('d M Y H:i')); ?></td>
                        <td>
                            <span class="badge rounded-pill px-3" style="
                                <?php switch($orden->estado):
                                    case ('pendiente'): ?>  background:#fff3cd;color:#856404; <?php break; ?>
                                    <?php case ('procesando'): ?> background:#cff4fc;color:#055160; <?php break; ?>
                                    <?php case ('completado'): ?> background:#d1e7dd;color:#0f5132; <?php break; ?>
                                    <?php case ('cancelado'): ?>  background:#f8d7da;color:#842029; <?php break; ?>
                                    <?php default: ?>            background:#e2e3e5;color:#41464b;
                                <?php endswitch; ?>
                            ">
                                <i class="bi <?php echo e($orden->icono()); ?> me-1"></i><?php echo e(ucfirst($orden->estado)); ?>

                            </span>
                        </td>
                        <td class="text-end fw-bold">$<?php echo e(number_format($orden->total, 2)); ?></td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="<?php echo e(route('admin.erp.ordenes.show', $orden)); ?>"
                                   class="btn btn-sm btn-outline-primary rounded-3"
                                   title="Ver detalle">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if(!in_array($orden->estado, ['completado','cancelado'])): ?>
                                    <form method="POST" action="<?php echo e(route('admin.erp.ordenes.procesar', $orden)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit"
                                                class="btn btn-sm btn-success rounded-3"
                                                title="Procesar orden"
                                                onclick="return confirm('¿Procesar esta orden? Se descontará inventario y se generará el pedido automáticamente.')">
                                            <i class="bi bi-play-fill"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="bi bi-briefcase fs-2 d-block mb-2"></i>
                            No hay órdenes registradas.
                            <a href="<?php echo e(route('admin.erp.ordenes.create')); ?>" class="d-block mt-2">Crear primera orden</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($ordenes->hasPages()): ?>
        <div class="p-3"><?php echo e($ordenes->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('administrador.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Usuario\Desktop\TIC 8\NE2\NUEVO\gaterillas\resources\views/administrador/erp/ordenes/index.blade.php ENDPATH**/ ?>