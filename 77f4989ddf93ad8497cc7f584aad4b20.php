<?php $__env->startSection('titulo', 'Categorías'); ?>

<?php $__env->startSection('contenido'); ?>

    <section class="encabezado-pagina">
        <p>Organiza tu menú</p>
        <h2>Administración de categorías</h2>
        <span class="texto-intro">Estas son las categorías en las que se agrupan nuestros postres.</span>
    </section>

    <section class="menu-completo">
        <div class="filtros-categoria">
            <span class="activo">Todos</span>
            <span>Fríos</span>
            <span>Chocolate</span>
            <span>Frutas</span>
        </div>

        <div class="Postres">
            <div class="cucha">
                <img src="<?php echo e(asset('images/tres-leches.jpg')); ?>" alt="Postres fríos">
                <h3>Fríos</h3>
                <p class="descripcion">Tres leches, granola y postres refrigerados.</p>
                <p class="precio">2 productos</p>
            </div>

            <div class="cucha">
                <img src="<?php echo e(asset('images/pudin.jpg')); ?>" alt="Postres de chocolate">
                <h3>Chocolate</h3>
                <p class="descripcion">Pudín y especiales de chocolate para los más golosos.</p>
                <p class="precio">2 productos</p>
            </div>

            <div class="cucha">
                <img src="<?php echo e(asset('images/fresas-con-crema.jpg')); ?>" alt="Postres de frutas">
                <h3>Frutas</h3>
                <p class="descripcion">Fresas con crema y combinaciones con fruta fresca.</p>
                <p class="precio">1 producto</p>
            </div>
        </div>
    </section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\adso\proyectoadso\resources\views/categorias.blade.php ENDPATH**/ ?>