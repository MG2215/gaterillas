<?php $__env->startSection('title', 'Nueva Orden Empresarial'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="<?php echo e(route('admin.erp.ordenes.index')); ?>" class="btn btn-outline-secondary rounded-circle p-2">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">Nueva Orden Empresarial</h4>
        <p class="text-muted small mb-0">Centralización ERP · 3.1</p>
    </div>
</div>

<?php if($errors->any()): ?>
    <div class="alert alert-danger rounded-4">
        <ul class="mb-0 ps-3">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <li><?php echo e($e); ?></li> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="<?php echo e(route('admin.erp.ordenes.store')); ?>" id="formOrden">
<?php echo csrf_field(); ?>
<div class="row g-4">

    
    <div class="col-lg-8">

        
        <div class="card shadow-sm rounded-4 p-4 mb-3">
            <h6 class="fw-bold mb-3"><i class="bi bi-person-circle me-2 text-primary"></i>Cliente (CRM)</h6>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Seleccionar cliente <span class="text-danger">*</span></label>
                <select name="cliente_id" class="form-select rounded-4" required>
                    <option value="">— Elige un cliente —</option>
                    <?php $__currentLoopData = $clientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->id); ?>" <?php if(old('cliente_id') == $c->id): echo 'selected'; endif; ?>>
                            <?php echo e($c->name); ?> · <?php echo e($c->email); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php if($clientes->isEmpty()): ?>
                    <div class="text-danger small mt-1"><i class="bi bi-exclamation-triangle me-1"></i>No hay clientes registrados.</div>
                <?php endif; ?>
            </div>
            <div>
                <label class="form-label fw-semibold small">Notas internas</label>
                <textarea name="notas" class="form-control rounded-4" rows="2" placeholder="Indicaciones especiales..."><?php echo e(old('notas')); ?></textarea>
            </div>
        </div>

        
        <div class="card shadow-sm rounded-4 p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-bag-plus me-2 text-success"></i>Productos
                    <span class="badge bg-success bg-opacity-15 text-success ms-2"><?php echo e($variantes->count()); ?> disponibles</span>
                </h6>
                <button type="button" class="btn btn-sm btn-success rounded-pill px-3" id="btnAdd">
                    <i class="bi bi-plus-circle me-1"></i> Agregar producto
                </button>
            </div>

            <div id="listaItems"></div>

            <p class="text-muted small text-center mt-2 mb-0" id="msgVacio">
                <i class="bi bi-info-circle me-1"></i>Haz clic en "Agregar producto" para comenzar.
            </p>
        </div>
    </div>

    
    <div class="col-lg-4">
        <div class="card shadow-sm rounded-4 p-4" style="position:sticky;top:90px;">
            <h6 class="fw-bold mb-3"><i class="bi bi-receipt me-2 text-warning"></i>Resumen</h6>
            <div id="resumen">
                <p class="text-muted small text-center mb-0">Sin productos agregados.</p>
            </div>
            <hr>
            <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
                <span>Total</span>
                <span class="text-success" id="lblTotal">$0.00</span>
            </div>
            <button type="submit" class="btn btn-primary rounded-4 w-100 fw-bold py-2">
                <i class="bi bi-briefcase-fill me-2"></i>Crear orden
            </button>
            <a href="<?php echo e(route('admin.erp.ordenes.index')); ?>" class="btn btn-outline-secondary rounded-4 w-100 mt-2">Cancelar</a>
        </div>
    </div>

</div>
</form>

<script>
// Datos de productos desde PHP
var productos = [
<?php $__currentLoopData = $variantes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    { id: <?php echo e($v->id); ?>, nombre: "<?php echo e(addslashes(($v->producto->nombre ?? 'Producto') . ' – ' . $v->nombre)); ?>", precio: <?php echo e($v->precio); ?> },
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
];

var contador = 0;

document.getElementById('btnAdd').onclick = function() {
    agregarFila();
};

function agregarFila() {
    document.getElementById('msgVacio').style.display = 'none';

    var n = contador++;
    var div = document.createElement('div');
    div.id = 'fila_' + n;
    div.style.cssText = 'background:#f8f9fa;border-radius:12px;padding:12px;margin-bottom:8px;border:1px solid #e9ecef;';

    // Construir select
    var opts = '<option value="">— Selecciona —</option>';
    for (var i = 0; i < productos.length; i++) {
        opts += '<option value="' + productos[i].id + '" data-precio="' + productos[i].precio + '">' +
                productos[i].nombre + ' ($' + parseFloat(productos[i].precio).toFixed(2) + ')</option>';
    }

    div.innerHTML =
        '<div class="row g-2 align-items-end">' +
            '<div class="col-md-5">' +
                '<label class="form-label small fw-semibold mb-1">Producto</label>' +
                '<select name="items[' + n + '][variante_id]" class="form-select form-select-sm rounded-3" required onchange="autoprecio(this,'+ n +')">' +
                opts +
                '</select>' +
            '</div>' +
            '<div class="col-md-2">' +
                '<label class="form-label small fw-semibold mb-1">Cantidad</label>' +
                '<input type="number" id="qty_' + n + '" name="items[' + n + '][cantidad]" class="form-control form-control-sm rounded-3" value="1" min="1" required oninput="calcular(' + n + ')">' +
            '</div>' +
            '<div class="col-md-2">' +
                '<label class="form-label small fw-semibold mb-1">Precio</label>' +
                '<input type="number" id="precio_' + n + '" name="items[' + n + '][precio_unitario]" class="form-control form-control-sm rounded-3" step="0.01" placeholder="0.00" required oninput="calcular(' + n + ')">' +
            '</div>' +
            '<div class="col-md-2">' +
                '<label class="form-label small fw-semibold mb-1">Subtotal</label>' +
                '<div id="sub_' + n + '" class="text-success fw-bold small py-2">$0.00</div>' +
            '</div>' +
            '<div class="col-md-1">' +
                '<button type="button" class="btn btn-sm btn-outline-danger rounded-3" onclick="eliminar(' + n + ')" title="Eliminar">' +
                '<i class="bi bi-trash"></i></button>' +
            '</div>' +
        '</div>';

    document.getElementById('listaItems').appendChild(div);
    actualizarResumen();
}

function autoprecio(sel, n) {
    var opt = sel.options[sel.selectedIndex];
    var precio = opt.getAttribute('data-precio') || '';
    document.getElementById('precio_' + n).value = precio;
    calcular(n);
}

function calcular(n) {
    var qty   = parseFloat(document.getElementById('qty_' + n).value) || 0;
    var prec  = parseFloat(document.getElementById('precio_' + n).value) || 0;
    var sub   = qty * prec;
    document.getElementById('sub_' + n).textContent = '$' + sub.toFixed(2);
    actualizarTotal();
    actualizarResumen();
}

function eliminar(n) {
    var fila = document.getElementById('fila_' + n);
    if (fila) fila.remove();
    var filas = document.getElementById('listaItems').children;
    if (filas.length === 0) {
        document.getElementById('msgVacio').style.display = '';
    }
    actualizarTotal();
    actualizarResumen();
}

function actualizarTotal() {
    var subs = document.querySelectorAll('[id^="sub_"]');
    var total = 0;
    subs.forEach(function(s) {
        total += parseFloat(s.textContent.replace('$','')) || 0;
    });
    document.getElementById('lblTotal').textContent = '$' + total.toFixed(2);
}

function actualizarResumen() {
    var filas = document.getElementById('listaItems').children;
    if (!filas.length) {
        document.getElementById('resumen').innerHTML = '<p class="text-muted small text-center mb-0">Sin productos agregados.</p>';
        return;
    }
    var html = '';
    for (var i = 0; i < filas.length; i++) {
        var sel = filas[i].querySelector('select');
        var nombre = sel && sel.selectedIndex > 0 ? sel.options[sel.selectedIndex].text : '—';
        var idFila = filas[i].id.replace('fila_','');
        var sub = document.getElementById('sub_' + idFila);
        var subVal = sub ? sub.textContent : '$0.00';
        html += '<div class="d-flex justify-content-between small mb-1 gap-2">' +
                    '<span class="text-muted text-truncate" style="max-width:140px">' + nombre + '</span>' +
                    '<span class="fw-semibold text-nowrap">' + subVal + '</span>' +
                '</div>';
    }
    document.getElementById('resumen').innerHTML = html;
}
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('administrador.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Usuario\Desktop\TIC 8\NE2\NUEVO\gaterillas\resources\views/administrador/erp/ordenes/create.blade.php ENDPATH**/ ?>