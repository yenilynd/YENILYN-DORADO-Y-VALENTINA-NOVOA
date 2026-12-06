<?php $__env->startSection('titulo', 'Usuarios'); ?>

<?php $__env->startSection('contenido'); ?>

    <section class="encabezado-pagina">
        <p>Nuestra comunidad</p>
        <h2>Administración de usuarios</h2>
        <span class="texto-intro">Clientes y administradores registrados en el sistema.</span>
    </section>

    <section class="usuarios-contenido">
        <ul class="lista-usuarios">
            <li class="tarjeta-usuario">
                <span class="avatar">LG</span>
                <div>
                    <h3>Laura Gómez</h3>
                    <p>Cliente</p>
                </div>
            </li>
            <li class="tarjeta-usuario">
                <span class="avatar">CR</span>
                <div>
                    <h3>Carlos Ramírez</h3>
                    <p>Cliente</p>
                </div>
            </li>
            <li class="tarjeta-usuario">
                <span class="avatar">AM</span>
                <div>
                    <h3>Ana Martínez</h3>
                    <p>Administradora</p>
                </div>
            </li>
        </ul>

        <div class="tarjeta-login">
            <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Sweety Bites" class="logo-login">
            <p class="lema">Postres que hacen la vida más dulce</p>

            <h3>¡Bienvenido!</h3>
            <p class="subtexto">Inicia sesión para continuar</p>

            <form action="#" method="GET">
                <div class="campo-login">
                    <label for="cedula-login">Cédula</label>
                    <input type="text" id="cedula-login" placeholder="Ingresa tu cédula">
                </div>

                <div class="campo-login">
                    <label for="clave-login">Contraseña</label>
                    <input type="password" id="clave-login" placeholder="Ingresa tu contraseña">
                </div>

                <button type="button" class="btn-principal">Iniciar sesión</button>
            </form>
        </div>
    </section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\adso\proyectoadso\resources\views/usuarios.blade.php ENDPATH**/ ?>