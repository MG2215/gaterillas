<?php $__env->startSection('title','Reportes / Métricas'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1 text-uppercase" style="font-weight:900;">Métricas y Análisis</h1>
        <div class="text-muted">
            Datos reales de tu base (Pedidos + Items + Sucursales) •
            <?php echo e(\Carbon\Carbon::parse($from)->format('d/m/Y')); ?> — <?php echo e(\Carbon\Carbon::parse($to)->format('d/m/Y')); ?>

        </div>
    </div>

    <form class="d-flex gap-2" method="GET" action="<?php echo e(url()->current()); ?>">
        <select name="periodo" class="form-select rounded-pill" onchange="this.form.submit()">
            <option value="hoy" <?php if($periodo==='hoy' ): echo 'selected'; endif; ?>>Hoy</option>
            <option value="semana" <?php if($periodo==='semana' ): echo 'selected'; endif; ?>>Semana</option>
            <option value="mes" <?php if($periodo==='mes' ): echo 'selected'; endif; ?>>Mes</option>
            <option value="anio" <?php if($periodo==='anio' ): echo 'selected'; endif; ?>>Año</option>
            <option value="14d" <?php if($periodo==='14d' ): echo 'selected'; endif; ?>>Últimos 14 días</option>
        </select>
        <a href="<?php echo e(url()->current()); ?>" class="btn btn-outline-dark rounded-pill">
            <i class="bi bi-x-circle"></i> Limpiar
        </a>
    </form>
</div>


<div class="row g-3 mb-3">
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="text-muted small">Ingresos (periodo)</div>
                <div class="h3 mb-0" style="font-weight:900;">$ <?php echo e(number_format($ingresos,2)); ?></div>

                <div class="small text-muted mt-2">
                    <?php if(!is_null($variacionIngresos)): ?>
                    <i class="bi bi-graph-up"></i>
                    <?php echo e($variacionIngresos >= 0 ? '+' : ''); ?><?php echo e($variacionIngresos); ?>% vs periodo anterior
                    <?php else: ?>
                    <i class="bi bi-info-circle"></i> Sin periodo anterior para comparar
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="text-muted small">Pedidos (periodo)</div>
                <div class="h3 mb-0" style="font-weight:900;"><?php echo e(number_format($pedidos)); ?></div>
                <div class="small text-muted mt-2"><i class="bi bi-receipt"></i> Pedidos completados</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="text-muted small">Ticket promedio</div>
                <div class="h3 mb-0" style="font-weight:900;">$ <?php echo e(number_format($ticketProm,2)); ?></div>
                <div class="small text-muted mt-2"><i class="bi bi-cash-stack"></i> Ingreso / pedidos</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="text-muted small">Recompra</div>
                <div class="h3 mb-0" style="font-weight:900;"><?php echo e($recompra); ?>%</div>
                <div class="small text-muted mt-2"><i class="bi bi-arrow-repeat"></i> Clientes con 2+ compras</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">

    
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                    <div>
                        <div class="text-uppercase" style="font-weight:900;">Pedidos por día (últimos 14 días)</div>
                        <div class="text-muted small">Tendencia para planeación</div>
                    </div>
                    <span class="badge rounded-pill text-white" style="background:#c51f2a;">Real</span>
                </div>
                <div style="height:320px;">
                    <canvas id="chartPedidosDia"></canvas>
                </div>
            </div>
        </div>
    </div>

    
    <div class="col-12 col-xl-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="text-uppercase mb-2" style="font-weight:900;">Ventas por sucursal</div>
                <div class="text-muted small mb-3">Participación por ubicación</div>
                <div style="height:320px;">
                    <canvas id="chartSucursal"></canvas>
                </div>
            </div>
        </div>
    </div>

    
    <div class="col-12 col-xl-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="text-uppercase mb-2" style="font-weight:900;">Tipos de pago</div>
                <div class="text-muted small mb-3">Distribución por método</div>
                <div style="height:320px;">
                    <canvas id="chartPago"></canvas>
                </div>
            </div>
        </div>
    </div>

    
    <div class="col-12 col-xl-5">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="text-uppercase mb-2" style="font-weight:900;">Navegadores de ingreso</div>
                <div class="text-muted small mb-3">Basado en pedidos registrados</div>
                <div style="height:320px;">
                    <canvas id="chartNavegadores"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-7">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                    <div>
                        <div class="text-uppercase" style="font-weight:900;">Top productos vendidos</div>
                        <div class="text-muted small">Por cantidad (pedido_items)</div>
                    </div>

                    <?php if(collect($charts['topPorTipo']['labels'] ?? [])->count() > 0): ?>
                    <span class="badge rounded-pill text-white" style="background:#111;">Con tipo</span>
                    <?php else: ?>
                    <span class="badge rounded-pill text-bg-light">Sin tipo</span>
                    <?php endif; ?>
                </div>

                <div style="height:320px;">
                    <canvas id="chartTopProductos"></canvas>
                </div>

                
                <?php if(collect($charts['topPorTipo']['labels'] ?? [])->count() > 0): ?>
                <hr>
                <div class="small text-muted">
                    <span class="fw-semibold">Por tipo:</span>
                    <?php $__currentLoopData = $charts['topPorTipo']['labels']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span class="me-2">
                        <?php echo e($t); ?>:
                        <span class="fw-semibold"><?php echo e($charts['topPorTipo']['data'][$i]); ?></span>
                    </span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // ===== Datos desde PHP (evita el problema del "->" y del editor) =====
    const charts = <?php echo json_encode($charts, 15, 512) ?>;

    // ===== Helpers =====
    function makeChart(ctxId, config) {
        const el = document.getElementById(ctxId);
        if (!el) return;
        return new Chart(el, config);
    }

    // ===== 1) Line: pedidos por día =====
    makeChart('chartPedidosDia', {
        type: 'line',
        data: {
            labels: charts.pedidosPorDia.labels,
            datasets: [{
                label: 'Pedidos',
                data: charts.pedidosPorDia.data,
                tension: .35,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true
                }
            }
        }
    });

    // ===== 2) Pie: ventas por sucursal =====
    makeChart('chartSucursal', {
        type: 'pie',
        data: {
            labels: charts.ventasSucursal.labels,
            datasets: [{
                data: charts.ventasSucursal.data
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

    // ===== 3) Doughnut: métodos de pago =====
    makeChart('chartPago', {
        type: 'doughnut',
        data: {
            labels: charts.metodosPago.labels,
            datasets: [{
                data: charts.metodosPago.data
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

    // ===== 4) Doughnut: navegadores =====
    makeChart('chartNavegadores', {
        type: 'doughnut',
        data: {
            labels: charts.navegadores.labels,
            datasets: [{
                data: charts.navegadores.data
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

    // ===== 5) Bar: top productos =====
    makeChart('chartTopProductos', {
        type: 'bar',
        data: {
            labels: charts.topVariantes.labels,
            datasets: [{
                label: 'Cantidad',
                data: charts.topVariantes.data
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true
                }
            }
        }
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Usuario\Desktop\TIC 8\NE2\NUEVO\gaterillas\resources\views/administrador/reportes.blade.php ENDPATH**/ ?>