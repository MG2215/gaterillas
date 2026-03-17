<?php $__env->startSection('title','Mi Cuenta'); ?>

<?php $__env->startSection('content'); ?>
<?php
$avatarUrl = $user->avatar
? asset('storage/'.$user->avatar)
: 'https://ui-avatars.com/api/?name='.urlencode($user->name);
?>

<div class="mb-4">
    <h1 class="h3 mb-1 text-uppercase fw-bold">Mi cuenta / Ajustes</h1>
    <div class="text-muted">Administra tu perfil y seguridad.</div>
</div>

<?php if(session('ok')): ?>
<div class="alert alert-success"><?php echo e(session('ok')); ?></div>
<?php endif; ?>

<div class="row g-3">

    
    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Datos personales</h5>

                <form method="POST" action="<?php echo e(route('admin.cuenta.update')); ?>" enctype="multipart/form-data" class="row g-3">
                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

                    <div class="col-12 text-center">
                        <?php
                        $avatarUrl = $user->avatar
                        ? asset($user->avatar)
                        : 'https://ui-avatars.com/api/?name='.urlencode($user->name);
                        ?>

                        <img src="<?php echo e($avatarUrl); ?>"
                            width="90"
                            height="90"
                            class="rounded-circle mb-2"
                            style="object-fit:cover"
                            alt="Avatar">


                        <input type="file" name="avatar" class="form-control form-control-sm">
                    </div>

                    <div class="col-md-6">
                        <label>Nombre</label>
                        <input type="text" name="name" value="<?php echo e($user->name); ?>" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label>Correo</label>
                        <input type="email" name="email" value="<?php echo e($user->email); ?>" class="form-control">
                    </div>

                    <div class="col-12">
                        <label>Teléfono</label>
                        <input type="text" name="telefono" value="<?php echo e($user->telefono); ?>" class="form-control">
                    </div>

                    <div class="col-12 text-end">
                        <button class="btn rounded-pill text-white" style="background:#c51f2a;">
                            Guardar cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-body">
                <h5 class="fw-bold">Cambiar contraseña</h5>

                <form method="POST" action="<?php echo e(route('admin.cuenta.password')); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

                    <input type="password" name="current_password" placeholder="Contraseña actual" class="form-control mb-2">
                    <input type="password" name="password" placeholder="Nueva contraseña" class="form-control mb-2">
                    <input type="password" name="password_confirmation" placeholder="Confirmar contraseña" class="form-control mb-3">

                    <button class="btn btn-outline-dark w-100 rounded-pill">Actualizar</button>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <h5 class="text-danger fw-bold">Zona peligrosa</h5>
                <form method="POST" action="<?php echo e(route('admin.cuenta.destroy')); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <input type="password" name="password" placeholder="Confirma tu contraseña" class="form-control mb-2">
                    <button class="btn btn-outline-danger w-100 rounded-pill"
                        onclick="return confirm('¿Seguro que deseas eliminar tu cuenta?')">
                        Eliminar cuenta
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Usuario\Desktop\TIC 8\NE2\NUEVO\gaterillas\resources\views/administrador/usuarios/mi-cuenta.blade.php ENDPATH**/ ?>