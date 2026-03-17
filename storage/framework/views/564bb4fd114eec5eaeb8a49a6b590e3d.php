<?php $__env->startSection('title', 'Orden #' . $orden->id); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="<?php echo e(route('admin.erp.ordenes.index')); ?>" class="btn btn-outline-secondary rounded-circle p-2">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">
            Orden Empresarial <span class="text-muted">#<?php echo e($orden->id); ?></span>
        </h4>
        <p class="text-muted small mb-0">
            Creada <?php echo e($orden->created_at->format('d M Y H:i')); ?>

            · Por <strong><?php echo e($orden->usuario->name ?? 'Sistema'); ?></strong>
        </p>
    </div>
    <span class="badge bg-<?php echo e($orden->badgeColor()); ?> fs-6 px-3 py-2 rounded-pill ms-auto">
        <i class="bi <?php echo e($orden->icono()); ?> me-1"></i><?php echo e(ucfirst($orden->estado)); ?>

    </span>
</div>


<?php if(session('success')): ?>
    <div class="alert alert-success rounded-4 d-flex align-items-center gap-2">
        <i class="bi bi-check-circle-fill"></i> <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>
<?php if(session('error')): ?>
    <div class="alert alert-danger rounded-4 d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-circle-fill"></i> <?php echo e(session('error')); ?>

    </div>
<?php endif; ?>

<div class="row g-4">

    
    <div class="col-lg-8">

        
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
                        <?php $__currentLoopData = $orden->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold"><?php echo e($item->nombre_producto); ?></div>
                                    <?php if($item->variante): ?>
                                        <div class="text-muted small">
                                            <?php echo e($item->variante->producto->nombre ?? ''); ?>

                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center"><?php echo e($item->cantidad); ?></td>
                                <td class="text-end">$<?php echo e(number_format($item->precio_unitario, 2)); ?></td>
                                <td class="text-end pe-4 fw-bold">$<?php echo e(number_format($item->subtotal, 2)); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="3" class="text-end fw-bold pe-3">Total</td>
                            <td class="text-end pe-4 fw-bold text-success fs-5">
                                $<?php echo e(number_format($orden->total, 2)); ?>

                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        
        <?php if($orden->notas): ?>
            <div class="card shadow-sm rounded-4 p-4 mb-4">
                <h6 class="fw-bold mb-2"><i class="bi bi-chat-text me-2 text-secondary"></i>Notas internas</h6>
                <p class="text-muted mb-0"><?php echo e($orden->notas); ?></p>
            </div>
        <?php endif; ?>

        
        <?php if(!in_array($orden->estado, ['completado', 'cancelado'])): ?>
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
                        <form method="POST" action="<?php echo e(route('admin.erp.ordenes.procesar', $orden)); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit"
                                    class="btn btn-success rounded-pill px-4 fw-bold"
                                    onclick="return confirm('¿Procesar orden #<?php echo e($orden->id); ?>?\n\nSe ejecutará la automatización completa:\n• Registro en CRM\n• Descuento de inventario SCM\n• Historial de movimientos')">
                                <i class="bi bi-play-circle-fill me-2"></i>Procesar orden automáticamente
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="card rounded-4 p-3 bg-<?php echo e($orden->estado === 'completado' ? 'success' : 'danger'); ?> bg-opacity-10">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi <?php echo e($orden->estado === 'completado' ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger'); ?> fs-5"></i>
                    <span class="fw-semibold">
                        <?php echo e($orden->estado === 'completado'
                            ? 'Orden procesada — inventario y pedido actualizados automáticamente.'
                            : 'Orden cancelada — no se ejecutó automatización.'); ?>

                    </span>
                </div>
            </div>
        <?php endif; ?>
    </div>

    
    <div class="col-lg-4">

        
        <div class="card shadow-sm rounded-4 p-4 mb-3">
            <h6 class="fw-bold mb-3"><i class="bi bi-person-circle me-2 text-primary"></i>Cliente (CRM)</h6>
            <div class="fw-semibold"><?php echo e($orden->cliente->name ?? '—'); ?></div>
            <div class="text-muted small"><?php echo e($orden->cliente->email ?? ''); ?></div>
            <div class="text-muted small"><?php echo e($orden->cliente->telefono ?? ''); ?></div>
        </div>

        
        <?php if($orden->estado !== 'completado'): ?>
            <div class="card shadow-sm rounded-4 p-4 mb-3">
                <h6 class="fw-bold mb-3"><i class="bi bi-sliders me-2 text-secondary"></i>Cambiar estado</h6>
                <form method="POST" action="<?php echo e(route('admin.erp.ordenes.estado', $orden)); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                    <select name="estado" class="form-select rounded-4 mb-2">
                        <?php $__currentLoopData = ['pendiente','procesando','completado','cancelado']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($e); ?>" <?php if($orden->estado === $e): echo 'selected'; endif; ?>>
                                <?php echo e(ucfirst($e)); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <button class="btn btn-outline-primary rounded-4 w-100">Actualizar estado</button>
                </form>
            </div>
        <?php endif; ?>

        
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
                            <?php echo e($orden->estado === 'completado' ? 'Inventario descontado' : 'Pendiente de proceso'); ?>

                        </div>
                    </div>
                    <i class="bi bi-<?php echo e($orden->estado === 'completado' ? 'check-circle-fill text-success' : 'clock text-warning'); ?> ms-auto"></i>
                </div>
                <div class="d-flex align-items-center gap-2 p-2 rounded-3 bg-warning bg-opacity-10">
                    <i class="bi bi-receipt text-warning"></i>
                    <div>
                        <div class="fw-semibold small">Pedido generado</div>
                        <div class="text-muted" style="font-size:.72rem;">
                            <?php echo e($orden->estado === 'completado' ? 'Sí — vía automatización ERP' : 'Al procesar la orden'); ?>

                        </div>
                    </div>
                    <i class="bi bi-<?php echo e($orden->estado === 'completado' ? 'check-circle-fill text-success' : 'clock text-warning'); ?> ms-auto"></i>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('administrador.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Usuario\Desktop\TIC 8\NE2\NUEVO\gaterillas\resources\views/administrador/erp/ordenes/show.blade.php ENDPATH**/ ?>