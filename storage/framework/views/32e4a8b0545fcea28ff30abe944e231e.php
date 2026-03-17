<?php
$isActive = fn($name) => request()->routeIs($name) ? 'active' : '';
?>

<div class="p-3 p-lg-4">
    <div class="d-flex align-items-center gap-3 mb-3">
        <img src="<?php echo e(asset('img/logo.png')); ?>" onerror="this.style.display='none'"
            class="rounded-circle" style="width:48px;height:48px;object-fit:cover;">
        <div>
            <div class="text-uppercase" style="font-weight:900;">Administrador</div>
            <div class="text-muted small">Panel interno</div>
        </div>
    </div>

    <div class="list-group list-group-flush">

        <a href="<?php echo e(route('admin.dashboard')); ?>"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2 <?php echo e($isActive('admin.dashboard')); ?>"
            style="border:1px solid #eee;">
            <span class="fw-semibold"><i class="bi bi-speedometer2 me-2"></i>Panel / Resumen</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>

        <a href="<?php echo e(route('admin.productos.index')); ?>"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2 <?php echo e($isActive('admin.productos.index')); ?>"
            style="border:1px solid #eee;">
            <span class="fw-semibold"><i class="bi bi-bag-check me-2"></i>Productos</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>

        <a href="<?php echo e(route('admin.pedidos.index')); ?>"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2 <?php echo e($isActive('admin.pedidos.index')); ?>"
            style="border:1px solid #eee;">
            <span class="fw-semibold"><i class="bi bi-receipt me-2"></i>Pedidos</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>

        <a href="<?php echo e(route('admin.ganancias.index')); ?>"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2 <?php echo e($isActive('admin.ganancias.index')); ?>"
            style="border:1px solid #eee;">
            <span class="fw-semibold"><i class="bi bi-cash-coin me-2"></i>Ganancias</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>

        <a href="<?php echo e(route('admin.reportes.index')); ?>"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2 <?php echo e($isActive('admin.reportes.index')); ?>"
            style="border:1px solid #eee;">
            <span class="fw-semibold"><i class="bi bi-bar-chart-line me-2"></i>Reportes / Métricas</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>

        <a href="<?php echo e(route('admin.usuarios.index')); ?>"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2 <?php echo e($isActive('admin.usuarios.index')); ?>"
            style="border:1px solid #eee;">
            <span class="fw-semibold"><i class="bi bi-people me-2"></i>Usuarios</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>

        <a href="<?php echo e(route('admin.solicitudes.index')); ?>"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2 <?php echo e($isActive('admin.solicitudes.index')); ?>"
            style="border:1px solid #eee;">
            <span class="fw-semibold"><i class="bi bi-person-check me-2"></i>Aceptar usuarios</span>
            <span class="badge rounded-pill text-bg-danger">Pendientes</span>
        </a>
        <a href="<?php echo e(route('admin.proveedores.index')); ?>"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2 <?php echo e($isActive('admin.proveedores.index')); ?>"
            style="border:1px solid #eee;">

            <span class="fw-semibold">
                <i class="bi bi-box-seam me-2"></i>Inventario y proveedores
            </span>

            <i class="bi bi-chevron-right text-muted"></i>
        </a>

        
        <div class="mt-2 mb-1 text-uppercase small text-muted" style="letter-spacing:.12em;">
            ERP
        </div>

        <a href="<?php echo e(route('admin.erp.dashboard')); ?>"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2 <?php echo e($isActive('admin.erp.dashboard')); ?>"
            style="border:1px solid #eee;">
            <span class="fw-semibold"><i class="bi bi-cpu me-2"></i>Dashboard ERP</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>

        <a href="<?php echo e(route('admin.erp.ordenes.index')); ?>"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2 <?php echo e($isActive('admin.erp.ordenes.*')); ?>"
            style="border:1px solid #eee;">
            <span class="fw-semibold"><i class="bi bi-briefcase me-2"></i>Órdenes Empresariales</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>

        <a href="<?php echo e(route('admin.erp.estado')); ?>"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2 <?php echo e($isActive('admin.erp.estado')); ?>"
            style="border:1px solid #eee;">
            <span class="fw-semibold"><i class="bi bi-graph-up-arrow me-2"></i>Nivel ERP</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>

        <div class="mt-2 mb-2 text-uppercase small text-muted" style="letter-spacing:.12em;">
            Mi cuenta
        </div>

        <a href="<?php echo e(route('admin.cuenta')); ?>"
            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between rounded-4 mb-2 <?php echo e($isActive('admin.cuenta.edit')); ?>"
            style="border:1px solid #eee;">
            <span class="fw-semibold"><i class="bi bi-gear me-2"></i>Ajustes / Datos</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>

        <form method="POST" action="<?php echo e(route('logout')); ?>" class="mt-2">
            <?php echo csrf_field(); ?>
            <button class="btn w-100 rounded-pill text-white"
                style="background:#c51f2a;border-color:#c51f2a;">
                <i class="bi bi-box-arrow-right me-1"></i> Cerrar sesión
            </button>
        </form>

    </div>
</div><?php /**PATH C:\Users\Usuario\Desktop\TIC 8\NE2\NUEVO\gaterillas\resources\views/administrador/partials/sidebar.blade.php ENDPATH**/ ?>