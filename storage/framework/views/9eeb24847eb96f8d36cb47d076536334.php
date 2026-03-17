<?php $__env->startSection('title','Panel'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1 text-uppercase" style="font-weight:900;">Panel / Resumen</h1>
        <div class="text-muted">Ventas, pedidos, clientes y métricas generales.</div>
    </div>

    <div class="d-flex gap-2">
        <select class="form-select rounded-pill">
            <option>Hoy</option>
            <option>Semana</option>
            <option>Mes</option>
            <option>Año</option>
        </select>
        <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">
            <i class="bi bi-download me-1"></i> Exportar
        </button>
    </div>
</div>


<div class="row g-3 mb-3">
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-muted small">Ventas (hoy)</div>
                <div class="h4 mb-0" style="font-weight:900;">
                    $ <?php echo e(number_format($ventas,2)); ?>

                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-muted small">Pedidos (hoy)</div>
                <div class="h4 mb-0" style="font-weight:900;">
                    <?php echo e($pedidos); ?>

                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-muted small">Clientes recurrentes</div>
                <div class="h4 mb-0" style="font-weight:900;">
                    <?php echo e($porcentajeRecurrentes); ?>%
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-muted small">Pago más usado</div>
                <div class="h4 mb-0" style="font-weight:900;">
                    <?php echo e($metodoPago->metodo_pago ?? '—'); ?>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">

    
    <div class="col-12 col-xl-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-uppercase mb-2" style="font-weight:900;">Ventas por periodo</div>
                <div style="height:320px;">
                    <canvas id="ventasChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    
    <div class="col-12 col-xl-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-uppercase mb-2" style="font-weight:900;">Top productos</div>
                <div style="height:320px;">
                    <canvas id="topChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="text-uppercase mb-3" style="font-weight:900;">Estado de clientes</div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Cliente</th>
                                <th>Estado</th>
                                <th>Última compra</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $clientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center bg-white"
                                            style="width:44px;height:44px;border:3px solid var(--bs-<?php echo e($c['estado']); ?>);">
                                            <i class="bi bi-person-fill text-muted"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold"><?php echo e($c['user']->name); ?></div>
                                            <div class="text-muted small"><?php echo e($c['user']->email); ?></div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="badge rounded-pill text-bg-<?php echo e($c['estado']); ?>">
                                        <?php echo e(ucfirst($c['nivel'])); ?>

                                    </span>
                                </td>

                                <td class="text-muted">
                                    <?php echo e($c['ultimaCompra']?->diffForHumans() ?? 'Sin compras'); ?>

                                </td>

                                <td class="text-end">
                                    <button class="btn btn-outline-dark btn-sm rounded-pill">
                                        <i class="bi bi-eye"></i> Ver
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>
<script>
    const ventasCtx = document.getElementById('ventasChart');
    const topCtx = document.getElementById('topChart');

    const ventasLabels = <?php echo json_encode($ventasLabels, 15, 512) ?>;
    const ventasData = <?php echo json_encode($ventasData, 15, 512) ?>;

    new Chart(ventasCtx, {
        type: 'line',
        data: {
            labels: ventasLabels,
            datasets: [{
                label: 'Ventas',
                data: ventasData,
                tension: .35,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    const topLabels = <?php echo json_encode($topLabels, 15, 512) ?>;
    const topData = <?php echo json_encode($topData, 15, 512) ?>;

    new Chart(topCtx, {
        type: 'doughnut',
        data: {
            labels: topLabels,
            datasets: [{
                data: topData
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('administrador.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Usuario\Desktop\TIC 8\NE2\NUEVO\gaterillas\resources\views/administrador/dashboard.blade.php ENDPATH**/ ?>