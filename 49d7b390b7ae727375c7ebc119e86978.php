<?php $__env->startSection('titulo', 'Inicio'); ?>

<?php $__env->startSection('contenido'); ?>

    <!-- BANNER -->
    <section class="banner">
        <div class="B-imagen">
            <img src="<?php echo e(asset('images/banner.jpg')); ?>" alt="Postre">
        </div>

        <div class="B-text">
            <p>Postres hechos con amor</p>

            <h1>Pequeños placeres,
                <span>Grandes momentos</span>
            </h1>

            <p>Postres artesanales, frescos y personalizados para cada antojo y ocasión especial.</p>

            <a href="/productos" class="Boton">Ver productos</a>
        </div>
    </section>

    <!-- PRODUCTOS DESTACADOS -->
    <section class="Muestra contenedor">
        <p class="Subtitulo">Nuestros</p>
        <h2>Productos destacados</h2>

        <div class="Postres">
            <div class="cucha">
                <img src="<?php echo e(asset('images/tres-leches.jpg')); ?>" alt="Postre de tres leches">
                <h3>Postre de tres leches</h3>
                <p class="precio">$30.000</p>
                <a href="/productos" class="cucha-boton">Ver más</a>
            </div>

            <div class="cucha">
                <img src="<?php echo e(asset('images/granola.jpg')); ?>" alt="Postre de granola">
                <h3>Postre de granola</h3>
                <p class="precio">$35.000</p>
                <a href="/productos" class="cucha-boton">Ver más</a>
            </div>

            <div class="cucha">
                <img src="<?php echo e(asset('images/pudin.jpg')); ?>" alt="Pudín de chocolate">
                <h3>Pudín de chocolate</h3>
                <p class="precio">$25.000</p>
                <a href="/productos" class="cucha-boton">Ver más</a>
            </div>

            <div class="cucha">
                <img src="<?php echo e(asset('images/fresas-con-crema.jpg')); ?>" alt="Fresas con crema">
                <h3>Fresas con crema</h3>
                <p class="precio">$20.000</p>
                <a href="/productos" class="cucha-boton">Ver más</a>
            </div>
        </div>
    </section>

    <!-- PERSONALIZA -->
    <section class="personalizar">
        <div class="contenido">
            <p>Personaliza tu postre</p>
            <h2>¡Tu antojo, tus reglas!</h2>
            <p>Elige, combina y disfruta un postre hecho a tu medida</p>
            <a href="#contacto" class="boton">Contáctanos</a>
        </div>

        <div class="Imagen-p">
            <img src="<?php echo e(asset('images/personalizar.png')); ?>" alt="Postres personalizados">
        </div>
    </section>

    <!-- CONFIANZA -->
    <section class="confianza">
        <div class="item">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 4 5v6c0 5 3.4 9 8 11 4.6-2 8-6 8-11V5l-8-3Z"></path></svg>
            <div>
                <h4>Pagos seguros</h4>
                <p>Tu compra protegida</p>
            </div>
        </div>

        <div class="separador"></div>

        <div class="item">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 1 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8Z"></path></svg>
            <div>
                <h4>Productos frescos</h4>
                <p>Hechos al momento</p>
            </div>
        </div>

        <div class="separador"></div>

        <div class="item">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 2 2.9 6 6.6.9-4.8 4.6 1.1 6.5L12 17l-5.8 3 1.1-6.5-4.8-4.6 6.6-.9Z"></path></svg>
            <div>
                <h4>Atención personalizada</h4>
                <p>Siempre para ti</p>
            </div>
        </div>
    </section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\adso\proyectoadso\resources\views/inicio.blade.php ENDPATH**/ ?>