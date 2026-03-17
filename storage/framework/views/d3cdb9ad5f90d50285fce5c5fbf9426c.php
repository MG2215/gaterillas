<?php $__env->startSection('title','Proveedores e Inventario'); ?>

<?php $__env->startSection('content'); ?>
<?php
$isLow = fn($mp) => (int)($mp->cantidad_actual ?? 0) <= (int)($mp->minimo ?? 0);

    $badgeCat = fn($c) => match($c){
    'tapioca' => 'primary',
    'banderilla' => 'warning',
    'ambos' => 'dark',
    default => 'secondary'
    };

    $badgeEstado = fn($mp) => $isLow($mp) ? 'danger' : 'success';

    $fmtMoney = fn($n) => '$'.number_format((float)($n ?? 0), 2);

    $provName = fn($p) => $p?->nombre ?? '—';
    ?>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h1 class="h3 mb-1 text-uppercase" style="font-weight:900;">Proveedores e Inventario</h1>
            <div class="text-muted">Administra proveedores + stock de materias primas (tapioca y banderilla).</div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-outline-dark rounded-pill">
                <i class="bi bi-arrow-left"></i> Panel
            </a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">Materias primas</div>
                    <div class="h3 mb-0" style="font-weight:900;"><?php echo e($totalMP ?? 0); ?></div>
                    <div class="small text-muted mt-2"><i class="bi bi-box-seam"></i> Insumos registrados</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">Stock bajo</div>
                    <div class="h3 mb-0" style="font-weight:900;"><?php echo e($bajos ?? 0); ?></div>
                    <div class="small text-muted mt-2"><i class="bi bi-exclamation-triangle"></i> ≤ mínimo</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">Solicitudes pendientes</div>
                    <div class="h3 mb-0" style="font-weight:900;"><?php echo e($pendientes ?? 0); ?></div>
                    <div class="small text-muted mt-2"><i class="bi bi-clock-history"></i> Reabastecimientos</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">Acciones rápidas</div>

                    <form method="POST" action="<?php echo e(route('admin.materias.autoAsignar')); ?>" class="mt-2">
                        <?php echo csrf_field(); ?>
                        <button class="btn btn-outline-dark rounded-pill w-100 mb-2">
                            <i class="bi bi-magic"></i> Auto-asignar proveedor
                        </button>
                    </form>

                    <button class="btn rounded-pill w-100 text-white"
                        style="background:#c51f2a;border-color:#c51f2a;"
                        data-bs-toggle="modal" data-bs-target="#modalProveedorCrear">
                        <i class="bi bi-plus-circle"></i> Nuevo proveedor
                    </button>
                </div>
            </div>
        </div>
    </div>

    <ul class="nav nav-tabs mb-3" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-prov-tab" data-bs-toggle="tab" data-bs-target="#tab-prov" type="button" role="tab">
                <i class="bi bi-truck"></i> Proveedores
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-mp-tab" data-bs-toggle="tab" data-bs-target="#tab-mp" type="button" role="tab">
                <i class="bi bi-boxes"></i> Materia prima / Stock
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-metricas-tab" data-bs-toggle="tab" data-bs-target="#tab-metricas" type="button" role="tab">
                <i class="bi bi-graph-up"></i> Reportes y métricas
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-historial-tab" data-bs-toggle="tab" data-bs-target="#tab-historial" type="button" role="tab">
                <i class="bi bi-journal-text"></i> Historial
            </button>
        </li>
    </ul>

    <div class="tab-content">

        <div class="tab-pane fade show active" id="tab-prov" role="tabpanel" aria-labelledby="tab-prov-tab">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div>
                            <div class="text-uppercase" style="font-weight:900;">Proveedores</div>
                        </div>

                        <form method="GET" action="<?php echo e(route('admin.proveedores.index')); ?>" class="d-flex gap-2">
                            <input type="text" name="qprov" value="<?php echo e($qProv ?? ''); ?>" class="form-control rounded-pill"
                                placeholder="Buscar proveedor...">
                            <button class="btn btn-outline-dark rounded-pill">
                                <i class="bi bi-search"></i>
                            </button>
                            <a href="<?php echo e(route('admin.proveedores.index')); ?>" class="btn btn-outline-dark rounded-pill">
                                <i class="bi bi-x-circle"></i>
                            </a>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Proveedor</th>
                                    <th>Contacto</th>
                                    <th>Ubicación</th>
                                    <th>Pago / Entrega</th>
                                    <th>Calif.</th>
                                    <th>Estatus</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $proveedores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?php echo e($p->nombre); ?></div>
                                        <div class="text-muted small">
                                            <?php echo e($p->razon_social ?? '—'); ?>

                                            <?php if($p->rfc): ?> • RFC: <?php echo e($p->rfc); ?> <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="small">
                                        <div><span class="text-muted">Contacto:</span> <?php echo e($p->contacto ?? '—'); ?></div>
                                        <div><span class="text-muted">Email:</span> <?php echo e($p->email ?? '—'); ?></div>
                                        <div><span class="text-muted">Tel:</span> <?php echo e($p->telefono ?? '—'); ?></div>
                                        <div><span class="text-muted">WhatsApp:</span> <?php echo e($p->whatsapp ?? '—'); ?></div>
                                    </td>
                                    <td class="small">
                                        <div><?php echo e($p->ciudad ?? '—'); ?><?php echo e($p->estado ? ', '.$p->estado : ''); ?></div>
                                        <div class="text-muted"><?php echo e($p->direccion ?? ''); ?></div>
                                        <?php if($p->codigo_postal): ?>
                                        <div class="text-muted">CP: <?php echo e($p->codigo_postal); ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="small">
                                        <div><span class="text-muted">Pago:</span> <?php echo e($p->condiciones_pago ?? '—'); ?></div>
                                        <div><span class="text-muted">Entrega:</span> <?php echo e((int)$p->tiempo_entrega_dias); ?> día(s)</div>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill text-bg-dark">
                                            <?php echo e(number_format((float)$p->calificacion, 2)); ?>/5
                                        </span>
                                    </td>
                                    <td>
                                        <?php if($p->activo): ?>
                                        <span class="badge rounded-pill text-bg-success">Activo</span>
                                        <?php else: ?>
                                        <span class="badge rounded-pill text-bg-secondary">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex gap-2 justify-content-end flex-wrap">
                                            <button class="btn btn-outline-dark btn-sm rounded-pill"
                                                data-bs-toggle="modal" data-bs-target="#modalProveedorEditar-<?php echo e($p->id); ?>">
                                                <i class="bi bi-pencil-square"></i> Editar
                                            </button>

                                            <form method="POST" action="<?php echo e(route('admin.proveedores.destroy', $p)); ?>"
                                                onsubmit="return confirm('¿Eliminar proveedor?');">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button class="btn btn-danger btn-sm rounded-pill"
                                                    style="background:#c51f2a;border-color:#c51f2a;">
                                                    <i class="bi bi-trash"></i> Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <div class="modal fade" id="modalProveedorEditar-<?php echo e($p->id); ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                        <div class="modal-content rounded-4">
                                            <div class="modal-header">
                                                <h5 class="modal-title" style="font-weight:900;">Editar proveedor</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <form method="POST" action="<?php echo e(route('admin.proveedores.update', $p)); ?>">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PUT'); ?>
                                                <div class="modal-body">

                                                    <div class="row g-3">
                                                        <div class="col-12 col-md-6">
                                                            <label class="form-label small text-muted">Nombre</label>
                                                            <input name="nombre" class="form-control rounded-pill" value="<?php echo e($p->nombre); ?>" required>
                                                        </div>
                                                        <div class="col-12 col-md-6">
                                                            <label class="form-label small text-muted">Razón social</label>
                                                            <input name="razon_social" class="form-control rounded-pill" value="<?php echo e($p->razon_social); ?>">
                                                        </div>

                                                        <div class="col-12 col-md-4">
                                                            <label class="form-label small text-muted">RFC</label>
                                                            <input name="rfc" class="form-control rounded-pill" value="<?php echo e($p->rfc); ?>">
                                                        </div>
                                                        <div class="col-12 col-md-4">
                                                            <label class="form-label small text-muted">Calificación (0-5)</label>
                                                            <input name="calificacion" type="number" step="0.01" min="0" max="5"
                                                                class="form-control rounded-pill" value="<?php echo e($p->calificacion); ?>">
                                                        </div>
                                                        <div class="col-12 col-md-4 d-flex align-items-end">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" name="activo" value="1" id="act-<?php echo e($p->id); ?>" <?php if($p->activo): echo 'checked'; endif; ?>>
                                                                <label class="form-check-label" for="act-<?php echo e($p->id); ?>">Activo</label>
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-md-4">
                                                            <label class="form-label small text-muted">Contacto</label>
                                                            <input name="contacto" class="form-control rounded-pill" value="<?php echo e($p->contacto); ?>">
                                                        </div>
                                                        <div class="col-12 col-md-4">
                                                            <label class="form-label small text-muted">Email</label>
                                                            <input name="email" class="form-control rounded-pill" value="<?php echo e($p->email); ?>">
                                                        </div>
                                                        <div class="col-12 col-md-4">
                                                            <label class="form-label small text-muted">Teléfono</label>
                                                            <input name="telefono" class="form-control rounded-pill" value="<?php echo e($p->telefono); ?>">
                                                        </div>

                                                        <div class="col-12 col-md-4">
                                                            <label class="form-label small text-muted">WhatsApp</label>
                                                            <input name="whatsapp" class="form-control rounded-pill" value="<?php echo e($p->whatsapp); ?>">
                                                        </div>
                                                        <div class="col-12 col-md-8">
                                                            <label class="form-label small text-muted">Dirección</label>
                                                            <input name="direccion" class="form-control rounded-pill" value="<?php echo e($p->direccion); ?>">
                                                        </div>

                                                        <div class="col-12 col-md-4">
                                                            <label class="form-label small text-muted">Ciudad</label>
                                                            <input name="ciudad" class="form-control rounded-pill" value="<?php echo e($p->ciudad); ?>">
                                                        </div>
                                                        <div class="col-12 col-md-4">
                                                            <label class="form-label small text-muted">Estado</label>
                                                            <input name="estado" class="form-control rounded-pill" value="<?php echo e($p->estado); ?>">
                                                        </div>
                                                        <div class="col-12 col-md-4">
                                                            <label class="form-label small text-muted">Código postal</label>
                                                            <input name="codigo_postal" class="form-control rounded-pill" value="<?php echo e($p->codigo_postal); ?>">
                                                        </div>

                                                        <div class="col-12 col-md-6">
                                                            <label class="form-label small text-muted">Condiciones de pago</label>
                                                            <input name="condiciones_pago" class="form-control rounded-pill" value="<?php echo e($p->condiciones_pago); ?>" placeholder="Contado, 15 días, 30 días...">
                                                        </div>
                                                        <div class="col-12 col-md-6">
                                                            <label class="form-label small text-muted">Tiempo entrega (días)</label>
                                                            <input name="tiempo_entrega_dias" type="number" min="0" max="30"
                                                                class="form-control rounded-pill" value="<?php echo e($p->tiempo_entrega_dias); ?>">
                                                        </div>

                                                        <div class="col-12">
                                                            <label class="form-label small text-muted">Notas</label>
                                                            <textarea name="notas" rows="3" class="form-control rounded-4"><?php echo e($p->notas); ?></textarea>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-outline-dark rounded-pill" type="button" data-bs-dismiss="modal">Cancelar</button>
                                                    <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">
                                                        <i class="bi bi-save"></i> Guardar
                                                    </button>
                                                </div>
                                            </form>

                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-5">No hay proveedores registrados.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <hr class="my-4">

                    <div class="alert alert-light border rounded-4 mb-0">
                        <div class="fw-semibold mb-1"><i class="bi bi-lightbulb"></i> Consejo</div>
                        <div class="small text-muted mb-0">
                            Mantén “Tiempo de entrega” y “Calificación” actualizados para que la auto-asignación sea más confiable.
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-mp" role="tabpanel" aria-labelledby="tab-mp-tab">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div>
                            <div class="text-uppercase" style="font-weight:900;">Inventario de materia prima</div>
                            <div class="text-muted small">
                                Botón “Pedir” aparece cuando el stock llega al mínimo o menos.
                                <span class="badge rounded-pill text-bg-light">Soporta inmediato y espera 1 minuto</span>
                            </div>
                        </div>

                        <form method="GET" action="<?php echo e(route('admin.proveedores.index')); ?>" class="d-flex flex-wrap gap-2">
                            <input type="text" name="qmp" value="<?php echo e($qMp ?? ''); ?>" class="form-control rounded-pill"
                                placeholder="Buscar insumo (sku/nombre)...">
                            <select name="categoria" class="form-select rounded-pill">
                                <option value="">Todas</option>
                                <option value="tapioca" <?php if(($cat ?? '' )==='tapioca' ): echo 'selected'; endif; ?>>Tapioca</option>
                                <option value="banderilla" <?php if(($cat ?? '' )==='banderilla' ): echo 'selected'; endif; ?>>Banderilla</option>
                                <option value="ambos" <?php if(($cat ?? '' )==='ambos' ): echo 'selected'; endif; ?>>Ambos</option>
                            </select>

                            <button class="btn btn-outline-dark rounded-pill">
                                <i class="bi bi-search"></i>
                            </button>
                            <a href="<?php echo e(route('admin.proveedores.index')); ?>" class="btn btn-outline-dark rounded-pill">
                                <i class="bi bi-x-circle"></i>
                            </a>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Insumo</th>
                                    <th>Categoría</th>
                                    <th>Proveedor</th>
                                    <th class="text-center">Stock</th>
                                    <th class="text-center">Mínimo</th>
                                    <th class="text-center">Máximo</th>
                                    <th class="text-center">Tipo reabastecimiento</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $materias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?php echo e($mp->nombre); ?></div>
                                        <div class="text-muted small">
                                            SKU: <span class="fw-semibold"><?php echo e($mp->sku); ?></span>
                                            • Unidad: <?php echo e($mp->unidad); ?>

                                            <?php if(!is_null($mp->costo_unitario)): ?>
                                            • Costo: <span class="fw-semibold"><?php echo e($fmtMoney($mp->costo_unitario)); ?></span>
                                            <?php endif; ?>
                                            <?php if($mp->ubicacion): ?>
                                            • Ubicación: <?php echo e($mp->ubicacion); ?>

                                            <?php endif; ?>
                                            <?php if($mp->caducidad): ?>
                                            • Cad: <?php echo e($mp->caducidad->format('d/m/Y')); ?>

                                            <?php endif; ?>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="badge rounded-pill text-bg-<?php echo e($badgeCat($mp->categoria)); ?>">
                                            <?php echo e(strtoupper($mp->categoria)); ?>

                                        </span>
                                    </td>

                                    <td class="small">
                                        <div class="fw-semibold"><?php echo e($provName($mp->proveedor)); ?></div>
                                        <div class="text-muted">
                                            <?php if($mp->proveedor?->telefono): ?> Tel: <?php echo e($mp->proveedor->telefono); ?> <?php else: ?> — <?php endif; ?>
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        <span class="badge rounded-pill text-bg-<?php echo e($badgeEstado($mp)); ?>">
                                            <?php echo e((int)$mp->cantidad_actual); ?>

                                        </span>
                                    </td>

                                    <td class="text-center text-muted"><?php echo e((int)$mp->minimo); ?></td>
                                    <td class="text-center text-muted"><?php echo e((int)$mp->maximo); ?></td>

                                    <td class="text-center">
                                        <span class="badge rounded-pill text-bg-dark">
                                            <?php echo e(($mp->tipo_reabastecimiento ?? 'espera_1_minuto') === 'inmediato' ? 'Inmediato' : '1 minuto'); ?>

                                        </span>
                                    </td>

                                    <td class="text-end">
                                        <div class="d-flex gap-2 justify-content-end flex-wrap">
                                            <button class="btn btn-outline-dark btn-sm rounded-pill"
                                                data-bs-toggle="collapse" data-bs-target="#editMP-<?php echo e($mp->id); ?>">
                                                <i class="bi bi-pencil-square"></i> Editar
                                            </button>

                                            <?php if($isLow($mp)): ?>
                                            <button class="btn btn-danger btn-sm rounded-pill"
                                                style="background:#c51f2a;border-color:#c51f2a;"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalPedir-<?php echo e($mp->id); ?>">
                                                <i class="bi bi-send"></i> Pedir al proveedor
                                            </button>
                                            <?php else: ?>
                                            <button class="btn btn-outline-secondary btn-sm rounded-pill" disabled>
                                                <i class="bi bi-check2-circle"></i> Stock OK
                                            </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>

                                <tr class="collapse" id="editMP-<?php echo e($mp->id); ?>">
                                    <td colspan="8">
                                        <div class="card card-body border-0 bg-light rounded-4">
                                            <form method="POST" action="<?php echo e(route('admin.materias.update', $mp)); ?>">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PUT'); ?>

                                                <div class="row g-2">
                                                    <div class="col-12 col-md-4">
                                                        <label class="form-label small text-muted">Nombre</label>
                                                        <input name="nombre" class="form-control rounded-pill" value="<?php echo e($mp->nombre); ?>" required>
                                                    </div>

                                                    <div class="col-12 col-md-2">
                                                        <label class="form-label small text-muted">Categoría</label>
                                                        <select name="categoria" class="form-select rounded-pill" required>
                                                            <option value="tapioca" <?php if($mp->categoria === 'tapioca'): echo 'selected'; endif; ?>>Tapioca</option>
                                                            <option value="banderilla" <?php if($mp->categoria === 'banderilla'): echo 'selected'; endif; ?>>Banderilla</option>
                                                            <option value="ambos" <?php if($mp->categoria === 'ambos'): echo 'selected'; endif; ?>>Ambos</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-12 col-md-2">
                                                        <label class="form-label small text-muted">Unidad</label>
                                                        <select name="unidad" class="form-select rounded-pill">
                                                            <option value="pzas" <?php if($mp->unidad === 'pzas'): echo 'selected'; endif; ?>>pzas</option>
                                                            <option value="kg" <?php if($mp->unidad === 'kg'): echo 'selected'; endif; ?>>kg</option>
                                                            <option value="lt" <?php if($mp->unidad === 'lt'): echo 'selected'; endif; ?>>lt</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-12 col-md-2">
                                                        <label class="form-label small text-muted">Stock</label>
                                                        <input name="cantidad_actual" type="number" min="0" max="9999"
                                                            class="form-control rounded-pill" value="<?php echo e((int)$mp->cantidad_actual); ?>" required>
                                                    </div>

                                                    <div class="col-6 col-md-1">
                                                        <label class="form-label small text-muted">Min</label>
                                                        <input name="minimo" type="number" min="0" max="9999"
                                                            class="form-control rounded-pill" value="<?php echo e((int)$mp->minimo); ?>" required>
                                                    </div>

                                                    <div class="col-6 col-md-1">
                                                        <label class="form-label small text-muted">Max</label>
                                                        <input name="maximo" type="number" min="1" max="9999"
                                                            class="form-control rounded-pill" value="<?php echo e((int)$mp->maximo); ?>" required>
                                                    </div>

                                                    <div class="col-12 col-md-3">
                                                        <label class="form-label small text-muted">Costo unitario</label>
                                                        <input name="costo_unitario" type="number" step="0.01" min="0" max="999999"
                                                            class="form-control rounded-pill" value="<?php echo e($mp->costo_unitario); ?>">
                                                    </div>

                                                    <div class="col-12 col-md-3">
                                                        <label class="form-label small text-muted">Ubicación</label>
                                                        <input name="ubicacion" class="form-control rounded-pill" value="<?php echo e($mp->ubicacion); ?>" placeholder="Refrigeración / seco">
                                                    </div>

                                                    <div class="col-12 col-md-3">
                                                        <label class="form-label small text-muted">Caducidad</label>
                                                        <input name="caducidad" type="date" class="form-control rounded-pill"
                                                            value="<?php echo e($mp->caducidad?->format('Y-m-d')); ?>">
                                                    </div>

                                                    <div class="col-12 col-md-3">
                                                        <label class="form-label small text-muted">Proveedor</label>
                                                        <select name="proveedor_id" class="form-select rounded-pill">
                                                            <option value="">— Sin proveedor —</option>
                                                            <?php $__currentLoopData = $proveedores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option value="<?php echo e($p->id); ?>" <?php if((string)$mp->proveedor_id === (string)$p->id): echo 'selected'; endif; ?>>
                                                                <?php echo e($p->nombre); ?>

                                                            </option>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </select>
                                                    </div>

                                                    <div class="col-12 col-md-3">
                                                        <label class="form-label small text-muted">Tipo de reabastecimiento</label>
                                                        <select name="tipo_reabastecimiento" class="form-select rounded-pill" required>
                                                            <option value="inmediato" <?php if(($mp->tipo_reabastecimiento ?? '') === 'inmediato'): echo 'selected'; endif; ?>>Inmediato</option>
                                                            <option value="espera_1_minuto" <?php if(($mp->tipo_reabastecimiento ?? 'espera_1_minuto') === 'espera_1_minuto'): echo 'selected'; endif; ?>>Espera 1 minuto</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-12 col-md-2 d-flex align-items-end">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" name="activo" value="1" id="mpact-<?php echo e($mp->id); ?>" <?php if($mp->activo): echo 'checked'; endif; ?>>
                                                            <label class="form-check-label" for="mpact-<?php echo e($mp->id); ?>">Activo</label>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                                                        <button type="button" class="btn btn-outline-dark rounded-pill" data-bs-toggle="collapse" data-bs-target="#editMP-<?php echo e($mp->id); ?>">
                                                            Cancelar
                                                        </button>
                                                        <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">
                                                            <i class="bi bi-save"></i> Guardar
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <div class="modal fade" id="modalPedir-<?php echo e($mp->id); ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content rounded-4">
                                            <div class="modal-header">
                                                <h5 class="modal-title" style="font-weight:900;">Solicitar reabastecimiento</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <form method="POST" action="<?php echo e(route('admin.materias.pedir', $mp)); ?>">
                                                <?php echo csrf_field(); ?>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <div class="fw-semibold"><?php echo e($mp->nombre); ?></div>
                                                        <div class="text-muted small">
                                                            SKU: <?php echo e($mp->sku ?? '—'); ?> |
                                                            Stock actual: <?php echo e((int)$mp->cantidad_actual); ?> |
                                                            Máximo: <?php echo e((int)$mp->maximo); ?>

                                                        </div>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label small text-muted">Motivo</label>
                                                        <select name="motivo" class="form-select rounded-pill motivo-select" data-target="motivo-otro-<?php echo e($mp->id); ?>" required>
                                                            <option value="falta">Falta</option>
                                                            <option value="perdida">Pérdida</option>
                                                            <option value="caducidad">Caducidad</option>
                                                            <option value="dano">Daño</option>
                                                            <option value="otra">Otra</option>
                                                        </select>
                                                    </div>

                                                    <div class="mb-3 d-none" id="motivo-otro-<?php echo e($mp->id); ?>">
                                                        <label class="form-label small text-muted">Especifica otro motivo</label>
                                                        <input type="text" name="motivo_otro" class="form-control rounded-pill" placeholder="Describe la causa">
                                                    </div>

                                                    <div class="alert alert-light border rounded-4 mb-0">
                                                        <div class="small">
                                                            <strong>Tipo:</strong>
                                                            <?php echo e(($mp->tipo_reabastecimiento ?? 'espera_1_minuto') === 'inmediato' ? 'Inmediato' : 'Espera de 1 minuto'); ?>

                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-outline-dark rounded-pill" data-bs-dismiss="modal">Cancelar</button>
                                                    <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">
                                                        <i class="bi bi-send"></i> Confirmar solicitud
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-5">No hay materias primas registradas.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <hr class="my-4">

                    <div class="card border-0 bg-light rounded-4">
                        <div class="card-body">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <div>
                                    <div class="text-uppercase" style="font-weight:900;">Alta rápida de materia prima</div>
                                    <div class="text-muted small">Registra insumos y asígnales proveedor.</div>
                                </div>
                            </div>

                            <form method="POST" action="<?php echo e(route('admin.materias.store')); ?>">
                                <?php echo csrf_field(); ?>
                                <div class="row g-2">
                                    <div class="col-12 col-md-2">
                                        <label class="form-label small text-muted">SKU</label>
                                        <input name="sku" class="form-control rounded-pill" placeholder="MP-001" required>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <label class="form-label small text-muted">Nombre</label>
                                        <input name="nombre" class="form-control rounded-pill" placeholder="Leche entera 1L" required>
                                    </div>
                                    <div class="col-12 col-md-2">
                                        <label class="form-label small text-muted">Categoría</label>
                                        <select name="categoria" class="form-select rounded-pill" required>
                                            <option value="tapioca">Tapioca</option>
                                            <option value="banderilla">Banderilla</option>
                                            <option value="ambos" selected>Ambos</option>
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-1">
                                        <label class="form-label small text-muted">Unidad</label>
                                        <select name="unidad" class="form-select rounded-pill">
                                            <option value="pzas" selected>pzas</option>
                                            <option value="kg">kg</option>
                                            <option value="lt">lt</option>
                                        </select>
                                    </div>
                                    <div class="col-6 col-md-1">
                                        <label class="form-label small text-muted">Stock</label>
                                        <input name="cantidad_actual" type="number" min="0" max="9999" class="form-control rounded-pill" value="0" required>
                                    </div>
                                    <div class="col-6 col-md-1">
                                        <label class="form-label small text-muted">Min</label>
                                        <input name="minimo" type="number" min="0" max="9999" class="form-control rounded-pill" value="10" required>
                                    </div>
                                    <div class="col-6 col-md-1">
                                        <label class="form-label small text-muted">Max</label>
                                        <input name="maximo" type="number" min="1" max="9999" class="form-control rounded-pill" value="100" required>
                                    </div>
                                    <div class="col-6 col-md-1">
                                        <label class="form-label small text-muted">Costo</label>
                                        <input name="costo_unitario" type="number" step="0.01" min="0" class="form-control rounded-pill" value="0">
                                    </div>

                                    <div class="col-12 col-md-2">
                                        <label class="form-label small text-muted">Ubicación</label>
                                        <input name="ubicacion" class="form-control rounded-pill" placeholder="Refrigeración">
                                    </div>
                                    <div class="col-12 col-md-2">
                                        <label class="form-label small text-muted">Caducidad</label>
                                        <input name="caducidad" type="date" class="form-control rounded-pill">
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <label class="form-label small text-muted">Proveedor</label>
                                        <select name="proveedor_id" class="form-select rounded-pill">
                                            <option value="">— Sin proveedor —</option>
                                            <?php $__currentLoopData = $proveedores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($p->id); ?>"><?php echo e($p->nombre); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>

                                    <div class="col-12 col-md-2">
                                        <label class="form-label small text-muted">Tipo reabastecimiento</label>
                                        <select name="tipo_reabastecimiento" class="form-select rounded-pill" required>
                                            <option value="inmediato">Inmediato</option>
                                            <option value="espera_1_minuto" selected>Espera 1 minuto</option>
                                        </select>
                                    </div>

                                    <div class="col-12 col-md-2 d-flex align-items-end">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="activo" value="1" id="mpNewAct" checked>
                                            <label class="form-check-label" for="mpNewAct">Activo</label>
                                        </div>
                                    </div>

                                    <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                                        <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">
                                            <i class="bi bi-plus-circle"></i> Crear insumo
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <div class="alert alert-secondary mt-3 mb-0 rounded-4">
                                <div class="small">
                                    <strong>Regla de negocio:</strong> si el stock llega al mínimo o menor,
                                    se habilita “Pedir al proveedor”. El tipo de reabastecimiento puede ser inmediato
                                    o programado a 1 minuto, según la materia prima.
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-metricas" role="tabpanel" aria-labelledby="tab-metricas-tab">
            <div class="row g-3">
                <div class="col-12 col-xl-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body">
                            <div class="text-uppercase mb-2" style="font-weight:900;">Compras/solicitudes por proveedor</div>
                            <div class="text-muted small mb-3">Basado en reabastecimientos generados desde “Pedir al proveedor”.</div>

                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Proveedor</th>
                                            <th class="text-center">Solicitudes</th>
                                            <th class="text-center">Unidades</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__empty_1 = true; $__currentLoopData = $comprasPorProveedor; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            <td class="fw-semibold"><?php echo e($r->proveedor->nombre ?? '—'); ?></td>
                                            <td class="text-center"><span class="badge rounded-pill text-bg-dark"><?php echo e((int)$r->solicitudes); ?></span></td>
                                            <td class="text-center text-muted"><?php echo e((int)$r->total_unidades); ?></td>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-4">Aún no hay solicitudes registradas.</td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body">
                            <div class="text-uppercase mb-2" style="font-weight:900;">Rendimiento de proveedores</div>
                            <div class="text-muted small mb-3">
                                Cumplimiento = entregados / total • Tiempo promedio calculado en minutos.
                            </div>

                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Proveedor</th>
                                            <th class="text-center">Cumplimiento</th>
                                            <th class="text-center">Entregados</th>
                                            <th class="text-center">Tiempo prom.</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__empty_1 = true; $__currentLoopData = $rendimiento; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            <td class="fw-semibold"><?php echo e($r->proveedor->nombre ?? '—'); ?></td>
                                            <td class="text-center">
                                                <span class="badge rounded-pill text-bg-<?php echo e(($r->cumplimiento ?? 0) >= 80 ? 'success' : 'warning'); ?>">
                                                    <?php echo e((int)($r->cumplimiento ?? 0)); ?>%
                                                </span>
                                            </td>
                                            <td class="text-center text-muted"><?php echo e((int)($r->entregados ?? 0)); ?>/<?php echo e((int)($r->total ?? 0)); ?></td>
                                            <td class="text-center text-muted">
                                                <?php echo e(is_null($r->tiempo_promedio_min) ? '—' : ((int)$r->tiempo_promedio_min.' min')); ?>

                                            </td>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">Sin métricas todavía.</td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="alert alert-light border rounded-4 mt-3 mb-0"></div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-historial" role="tabpanel" aria-labelledby="tab-historial-tab">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="text-uppercase mb-2" style="font-weight:900;">Historial de solicitudes</div>
                    <div class="text-muted small mb-3">Últimos movimientos: solicitudes, estados y entregas.</div>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Fecha</th>
                                    <th>Proveedor</th>
                                    <th>Insumo</th>
                                    <th class="text-center">Solicitado</th>
                                    <th class="text-center">Tipo</th>
                                    <th class="text-center">Motivo</th>
                                    <th class="text-center">Estado actual</th>
                                    <th>Bitácora</th>
                                    <th class="text-end">Admin</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $historial; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                $estadoColor = match($h->estado){
                                'pendiente' => 'warning',
                                'en_proceso' => 'info',
                                'entregado' => 'success',
                                'cancelado' => 'secondary',
                                default => 'dark'
                                };

                                $motivoTexto = match($h->motivo){
                                'falta' => 'Falta',
                                'perdida' => 'Pérdida',
                                'caducidad' => 'Caducidad',
                                'dano' => 'Daño',
                                'otra' => 'Otra',
                                default => '—'
                                };
                                ?>
                                <tr>
                                    <td class="text-muted small">
                                        <?php echo e($h->created_at?->format('d/m/Y H:i') ?? '—'); ?>

                                    </td>

                                    <td class="fw-semibold"><?php echo e($h->proveedor->nombre ?? '—'); ?></td>

                                    <td>
                                        <div class="fw-semibold"><?php echo e($h->materiaPrima->nombre ?? '—'); ?></div>
                                        <div class="text-muted small">SKU: <?php echo e($h->materiaPrima->sku ?? '—'); ?></div>
                                    </td>

                                    <td class="text-center"><?php echo e((int)$h->cantidad_solicitada); ?></td>

                                    <td class="text-center">
                                        <span class="badge rounded-pill text-bg-dark">
                                            <?php echo e($h->tipo_reabastecimiento === 'inmediato' ? 'Inmediato' : '1 minuto'); ?>

                                        </span>
                                    </td>

                                    <td class="small">
                                        <div><?php echo e($motivoTexto); ?></div>
                                        <?php if($h->motivo === 'otra' && $h->motivo_otro): ?>
                                        <div class="text-muted"><?php echo e($h->motivo_otro); ?></div>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-center">
                                        <span class="badge rounded-pill text-bg-<?php echo e($estadoColor); ?>">
                                            <?php echo e(strtoupper($h->estado)); ?>

                                        </span>
                                    </td>

                                    <td class="small">
                                        <?php $__empty_2 = true; $__currentLoopData = $h->eventos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ev): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                        <?php
                                        $evColor = match($ev->estado){
                                        'pendiente' => 'warning',
                                        'en_proceso' => 'info',
                                        'entregado' => 'success',
                                        'cancelado' => 'secondary',
                                        default => 'dark'
                                        };
                                        ?>
                                        <div class="mb-2">
                                            <span class="badge text-bg-<?php echo e($evColor); ?>"><?php echo e(strtoupper($ev->estado)); ?></span>
                                            <span class="text-muted"><?php echo e($ev->created_at?->format('d/m/Y H:i:s')); ?></span>
                                            <?php if($ev->descripcion): ?>
                                            <div class="text-muted"><?php echo e($ev->descripcion); ?></div>
                                            <?php endif; ?>
                                        </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                        <span class="text-muted">Sin eventos</span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-end text-muted small"><?php echo e($h->admin->name ?? '—'); ?></td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-5">Sin historial todavía.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <div class="modal fade" id="modalProveedorCrear" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" style="font-weight:900;">Nuevo proveedor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form method="POST" action="<?php echo e(route('admin.proveedores.store')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label small text-muted">Nombre</label>
                                <input name="nombre" class="form-control rounded-pill" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label small text-muted">Razón social</label>
                                <input name="razon_social" class="form-control rounded-pill">
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small text-muted">RFC</label>
                                <input name="rfc" class="form-control rounded-pill">
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label small text-muted">Calificación (0-5)</label>
                                <input name="calificacion" type="number" step="0.01" min="0" max="5"
                                    class="form-control rounded-pill" value="5.00">
                            </div>
                            <div class="col-12 col-md-4 d-flex align-items-end">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="activo" value="1" id="provNewAct" checked>
                                    <label class="form-check-label" for="provNewAct">Activo</label>
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small text-muted">Contacto</label>
                                <input name="contacto" class="form-control rounded-pill">
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label small text-muted">Email</label>
                                <input name="email" class="form-control rounded-pill">
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label small text-muted">Teléfono</label>
                                <input name="telefono" class="form-control rounded-pill">
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small text-muted">WhatsApp</label>
                                <input name="whatsapp" class="form-control rounded-pill">
                            </div>
                            <div class="col-12 col-md-8">
                                <label class="form-label small text-muted">Dirección</label>
                                <input name="direccion" class="form-control rounded-pill">
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label small text-muted">Ciudad</label>
                                <input name="ciudad" class="form-control rounded-pill">
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label small text-muted">Estado</label>
                                <input name="estado" class="form-control rounded-pill">
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label small text-muted">Código postal</label>
                                <input name="codigo_postal" class="form-control rounded-pill">
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label small text-muted">Condiciones de pago</label>
                                <input name="condiciones_pago" class="form-control rounded-pill" placeholder="Contado, 15 días, 30 días...">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label small text-muted">Tiempo entrega (días)</label>
                                <input name="tiempo_entrega_dias" type="number" min="0" max="30"
                                    class="form-control rounded-pill" value="1">
                            </div>

                            <div class="col-12">
                                <label class="form-label small text-muted">Notas</label>
                                <textarea name="notas" rows="3" class="form-control rounded-4"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-outline-dark rounded-pill" type="button" data-bs-dismiss="modal">Cancelar</button>
                        <button class="btn rounded-pill text-white" style="background:#c51f2a;border-color:#c51f2a;">
                            <i class="bi bi-plus-circle"></i> Crear proveedor
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <?php $__env->stopSection(); ?>

    <?php $__env->startPush('scripts'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.motivo-select').forEach(function(select) {
                const toggleOtro = function() {
                    const targetId = select.dataset.target;
                    const target = document.getElementById(targetId);
                    if (!target) return;

                    if (select.value === 'otra') {
                        target.classList.remove('d-none');
                    } else {
                        target.classList.add('d-none');
                        const input = target.querySelector('input[name="motivo_otro"]');
                        if (input) input.value = '';
                    }
                };

                select.addEventListener('change', toggleOtro);
                toggleOtro();
            });
        });
    </script>
    @endpushs
<?php echo $__env->make('administrador.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Usuario\Desktop\TIC 8\NE2\NUEVO\gaterillas\resources\views/administrador/proveedores/index.blade.php ENDPATH**/ ?>