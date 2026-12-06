<?php $__env->startSection('titulo', 'Productos'); ?>

<?php $__env->startSection('contenido'); ?>

    <section class="encabezado-pagina">
        <p>Nuestro menú</p>
        <h1>Todos nuestros postres</h1>
    </section>

    <section class="menu-completo contenedor">
        <h2>Productos</h2>

        <!-- La vista recibe $productos desde ProductoController y la recorre -->
        <div class="Postres">
            <?php $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $producto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="cucha">
                    <img src="<?php echo e(asset('images/' . $producto['imagen'])); ?>" alt="<?php echo e($producto['nombre']); ?>">
                    <h3><?php echo e($producto['nombre']); ?></h3>
                    <p class="precio">$<?php echo e(number_format($producto['precio'], 0, ',', '.')); ?></p>
                    <a href="#contacto" class="cucha-boton">Pedir</a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\adso\proyectoadso\resources\views/productos.blade.php ENDPATH**/ ?>