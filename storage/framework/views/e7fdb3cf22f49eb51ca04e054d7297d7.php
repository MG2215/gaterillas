<?php $__env->startSection('title', 'Nivel ERP'); ?>

<?php $__env->startPush('head'); ?>
<style>
    .nivel-card {
        border: 2px solid transparent;
        border-radius: 16px;
        cursor: pointer;
        transition: all .2s;
    }
    .nivel-card:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,.10); }
    .nivel-card.activo { border-color: var(--bs-primary); background: rgba(13,110,253,.04); }
    .checklist-item { padding: 10px 14px; border-radius: 10px; margin-bottom: 6px; }
    .checklist-item.done { background: rgba(25,135,84,.07); }
    .checklist-item.pending { background: #f8f9fa; }
    .progress-erp { height: 14px; border-radius: 999px; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="<?php echo e(route('admin.erp.dashboard')); ?>" class="btn btn-outline-secondary rounded-circle p-2">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-graph-up-arrow me-2 text-primary"></i>Nivel de Madurez ERP</h4>
        <p class="text-muted small mb-0">Etapas de adopción del ERP — 3.3</p>
    </div>
</div>


<?php if(session('success')): ?>
    <div class="alert alert-success rounded-4 d-flex align-items-center gap-2">
        <i class="bi bi-check-circle-fill"></i> <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<div class="row g-4">

    
    <div class="col-lg-7">

        
        <div class="card shadow-sm rounded-4 p-4 mb-4"
             style="background: linear-gradient(135deg, #0d6efd11, #0d6efd05);">
            <div class="d-flex align-items-center gap-4">
                <div class="rounded-3 bg-<?php echo e($estado->color()); ?> bg-opacity-15 p-4 text-<?php echo e($estado->color()); ?>"
                     style="font-size:2.2rem;">
                    <?php switch($estado->nivel):
                        case ('Básico'): ?>       <i class="bi bi-battery"></i> <?php break; ?>
                        <?php case ('Integrado'): ?>    <i class="bi bi-diagram-3-fill"></i> <?php break; ?>
                        <?php case ('Automatizado'): ?> <i class="bi bi-lightning-charge-fill"></i> <?php break; ?>
                        <?php case ('Optimizado'): ?>   <i class="bi bi-trophy-fill"></i> <?php break; ?>
                    <?php endswitch; ?>
                </div>
                <div class="flex-fill">
                    <div class="text-muted small mb-1">Nivel actual del sistema</div>
                    <h3 class="fw-bold mb-1"><?php echo e($estado->nivel); ?></h3>
                    <p class="text-muted small mb-2"><?php echo e($estado->descripcion()); ?></p>
                    <div class="progress progress-erp mb-1">
                        <div class="progress-bar bg-<?php echo e($estado->color()); ?>"
                             style="width:<?php echo e($estado->porcentaje()); ?>%;"
                             role="progressbar">
                        </div>
                    </div>
                    <div class="text-muted small">
                        Progreso: <strong class="text-<?php echo e($estado->color()); ?>"><?php echo e($estado->porcentaje()); ?>%</strong>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="card shadow-sm rounded-4 p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-list-check me-2 text-primary"></i>Checklist de avance</h6>
            <?php $__currentLoopData = $estado->checklist(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="checklist-item <?php echo e($item['done'] ? 'done' : 'pending'); ?> d-flex align-items-center gap-3">
                    <?php if($item['done']): ?>
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                    <?php else: ?>
                        <i class="bi bi-circle text-muted fs-5"></i>
                    <?php endif; ?>
                    <span class="<?php echo e($item['done'] ? 'fw-semibold' : 'text-muted'); ?>">
                        <?php echo e($item['label']); ?>

                    </span>
                    <?php if($item['done']): ?>
                        <span class="badge bg-success bg-opacity-15 text-success rounded-pill ms-auto small">Logrado</span>
                    <?php else: ?>
                        <span class="badge bg-secondary bg-opacity-15 text-secondary rounded-pill ms-auto small">Pendiente</span>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    
    <div class="col-lg-5">
        <div class="card shadow-sm rounded-4 p-4 mb-4">
            <h6 class="fw-bold mb-4"><i class="bi bi-sliders me-2 text-secondary"></i>Actualizar nivel ERP</h6>

            <form method="POST" action="<?php echo e(route('admin.erp.estado.update')); ?>" id="formNivel">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <input type="hidden" name="nivel" id="nivelInput" value="<?php echo e($estado->nivel); ?>">

                <?php
                    $nivelesInfo = [
                        'Básico'       => ['color'=>'danger',  'icon'=>'bi-battery',              'desc'=>'Módulos independientes, operación manual.'],
                        'Integrado'    => ['color'=>'warning', 'icon'=>'bi-diagram-3-fill',       'desc'=>'CRM + SCM + ERP conectados y sin duplicación.'],
                        'Automatizado' => ['color'=>'info',    'icon'=>'bi-lightning-charge-fill','desc'=>'Procesos automáticos al realizar ventas.'],
                        'Optimizado'   => ['color'=>'success', 'icon'=>'bi-trophy-fill',          'desc'=>'KPIs, reportes y decisiones basadas en datos.'],
                    ];
                ?>

                <div class="d-flex flex-column gap-3 mb-4">
                    <?php $__currentLoopData = $nivelesInfo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nombre => $info): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="nivel-card p-3 d-flex align-items-center gap-3 <?php echo e($estado->nivel === $nombre ? 'activo' : ''); ?>"
                             onclick="selectNivel('<?php echo e($nombre); ?>', this)">
                            <div class="rounded-3 bg-<?php echo e($info['color']); ?> bg-opacity-15 p-2 text-<?php echo e($info['color']); ?>" style="font-size:1.3rem;">
                                <i class="bi <?php echo e($info['icon']); ?>"></i>
                            </div>
                            <div class="flex-fill">
                                <div class="fw-bold"><?php echo e($nombre); ?></div>
                                <div class="text-muted small"><?php echo e($info['desc']); ?></div>
                            </div>
                            <i class="bi bi-check-circle-fill text-primary fs-5 check-icon"
                               style="<?php echo e($estado->nivel === $nombre ? '' : 'display:none;'); ?>"></i>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <button type="submit" class="btn btn-primary rounded-4 w-100 fw-bold py-2">
                    <i class="bi bi-save me-2"></i>Guardar nivel ERP
                </button>
            </form>
        </div>

        
        <div class="card rounded-4 p-4" style="background:#f8f9fa; border:1px dashed #dee2e6;">
            <h6 class="fw-bold mb-3"><i class="bi bi-building me-2 text-secondary"></i>3.5 · ERP Comerciales de referencia</h6>
            <div class="row g-2">
                <?php $__currentLoopData = [
                    ['SAP',                '#0070F3','bi-briefcase-fill'],
                    ['Oracle ERP',         '#F80000','bi-database-fill'],
                    ['Odoo',               '#714B67','bi-boxes'],
                    ['Microsoft Dynamics', '#0078D4','bi-microsoft'],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$nombre, $color, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2 p-2 rounded-3 bg-white border">
                            <i class="bi <?php echo e($icon); ?>" style="color:<?php echo e($color); ?>; font-size:1.1rem;"></i>
                            <span class="small fw-semibold"><?php echo e($nombre); ?></span>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <p class="text-muted small mt-3 mb-0">
                Este módulo ERP simula características de sistemas empresariales reales como los anteriores,
                integrando CRM, SCM y automatización de procesos en una sola plataforma.
            </p>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function selectNivel(nombre, card) {
    // Quitar activo de todas
    document.querySelectorAll('.nivel-card').forEach(c => {
        c.classList.remove('activo');
        c.querySelector('.check-icon').style.display = 'none';
    });
    // Activar la seleccionada
    card.classList.add('activo');
    card.querySelector('.check-icon').style.display = '';
    document.getElementById('nivelInput').value = nombre;
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('administrador.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Usuario\Desktop\TIC 8\NE2\NUEVO\gaterillas\resources\views/administrador/erp/estado.blade.php ENDPATH**/ ?>