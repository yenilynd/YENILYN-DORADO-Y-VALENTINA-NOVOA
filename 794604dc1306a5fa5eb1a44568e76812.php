<?php $__env->startSection('titulo', 'Contacto'); ?>

<?php $__env->startSection('contenido'); ?>

    <section class="encabezado-pagina">
        <p>Hablemos</p>
        <h1>Contáctanos</h1>
    </section>

    <section class="form-contacto">
        <!-- Formulario solo visual (aún sin funcionalidad) -->
        <form action="#" method="GET">
            <fieldset>
                <legend>Escríbenos</legend>

                <div class="campo">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Tu nombre">
                </div>

                <div class="campo">
                    <label for="correo">Correo electrónico</label>
                    <input type="email" id="correo" name="correo" placeholder="tucorreo@ejemplo.com">
                </div>

                <div class="campo">
                    <label for="telefono">Teléfono</label>
                    <input type="tel" id="telefono" name="telefono" placeholder="+57 300 000 0000">
                </div>

                <div class="campo">
                    <label for="mensaje">Mensaje</label>
                    <textarea id="mensaje" name="mensaje" rows="5" placeholder="Cuéntanos qué postre quieres..."></textarea>
                </div>
            </fieldset>

            <button type="button" class="Boton">Enviar mensaje</button>
        </form>
    </section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\adso\proyectoadso\resources\views/contacto.blade.php ENDPATH**/ ?>