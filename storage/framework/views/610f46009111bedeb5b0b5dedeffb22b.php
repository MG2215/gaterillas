<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title','Panel'); ?> • Gaterillas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <?php echo $__env->yieldPushContent('head'); ?>
</head>

<body class="bg-light">
    
    <?php
    $user = auth()->user();

    $panelTopbar = $panelTopbar ?? (
    $user?->hasRole('cliente') ? 'cliente.partials.topbar' :
    ($user?->hasRole('vendedor') ? 'vendedor.partials.topbar' : 'administrador.partials.topbar')
    );

    $panelSidebar = $panelSidebar ?? (
    $user?->hasRole('cliente') ? 'cliente.partials.sidebar' :
    ($user?->hasRole('vendedor') ? 'vendedor.partials.sidebar' : 'administrador.partials.sidebar')
    );
    ?>

    <?php echo $__env->make($panelTopbar, array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="container-fluid">
        <div class="row g-0">
            
            <aside class="col-lg-2 d-none d-lg-block bg-white border-end" style="min-height: calc(100vh - 72px);">
                <?php echo $__env->make($panelSidebar, ['mode' => 'desktop'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </aside>

            <main class="col-12 col-lg-10">
                <div class="p-3 p-lg-4">

                    
                    <?php if(session('ok')): ?>
                    <div class="alert alert-success rounded-4">
                        <i class="bi bi-check-circle me-1"></i> <?php echo e(session('ok')); ?>

                    </div>
                    <?php endif; ?>

                    <?php if(session('error')): ?>
                    <div class="alert alert-danger rounded-4">
                        <i class="bi bi-exclamation-triangle me-1"></i> <?php echo e(session('error')); ?>

                    </div>
                    <?php endif; ?>

                    <?php if($errors->any()): ?>
                    <div class="alert alert-danger rounded-4">
                        <div class="fw-semibold mb-1">Revisa lo siguiente:</div>
                        <ul class="mb-0">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <li><?php echo e($e); ?></li> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <?php echo $__env->yieldContent('content'); ?>
                </div>
            </main>
        </div>
    </div>

    
    <div class="offcanvas offcanvas-start" tabindex="-1" id="panelSidebar" aria-labelledby="panelSidebarLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title" id="panelSidebarLabel" style="font-weight:900;">
                <img src="<?php echo e(asset('img/logo.png')); ?>" onerror="this.style.display='none'" class="me-2" style="width:28px;height:28px;border-radius:999px;">
                Panel
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0">
            <?php echo $__env->make($panelSidebar, ['mode' => 'mobile'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html><?php /**PATH C:\Users\Usuario\Desktop\TIC 8\NE2\NUEVO\gaterillas\resources\views/layouts/panel.blade.php ENDPATH**/ ?>