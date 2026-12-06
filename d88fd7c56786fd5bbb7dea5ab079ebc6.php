<?php $__env->startSection('titulo', 'Personalizar'); ?>

<?php $__env->startSection('contenido'); ?>

    <section class="encabezado-pagina">
        <p>Hecho para ti</p>
        <h2>Personaliza tu postre</h2>
    </section>

    <form class="form-personalizar" action="#" method="GET">

        <fieldset>
            <legend>1. Tus datos</legend>

            <div class="campo">
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" placeholder="Escribe tu nombre">
            </div>

            <div class="campo">
                <label for="telefono">Teléfono / WhatsApp</label>
                <input type="tel" id="telefono" placeholder="Ej: 300 000 0000">
            </div>
        </fieldset>

        <fieldset>
            <legend>2. Base del postre</legend>
            <div class="campo">
                <select id="base">
                    <option value="">Selecciona una base</option>
                    <option>Tres leches</option>
                    <option>Chocolate</option>
                    <option>Vainilla</option>
                    <option>Frutos rojos</option>
                    <option>Oreo</option>
                </select>
            </div>
        </fieldset>

        <fieldset>
            <legend>3. Toppings (elige los que quieras)</legend>
            <div class="opciones-grid">
                <label><input type="checkbox" name="topping" value="Fresas"> Fresas</label>
                <label><input type="checkbox" name="topping" value="Granola"> Granola</label>
                <label><input type="checkbox" name="topping" value="Chocolate"> Chocolate</label>
                <label><input type="checkbox" name="topping" value="Arequipe"> Arequipe</label>
                <label><input type="checkbox" name="topping" value="Galleta Oreo"> Galleta Oreo</label>
                <label><input type="checkbox" name="topping" value="Frutos secos"> Frutos secos</label>
            </div>
        </fieldset>

        <fieldset>
            <legend>4. Condiciones médicas o alimenticias</legend>

            <div class="campo">
                <label for="restriccion">¿Tienes alguna alergia, condición médica o restricción alimenticia?</label>
                <select id="restriccion">
                    <option value="Ninguna">No, ninguna</option>
                    <option value="Diabetes">Diabetes (sin azúcar)</option>
                    <option value="Intolerancia a la lactosa">Intolerancia a la lactosa</option>
                    <option value="Alergia a frutos secos">Alergia a frutos secos</option>
                    <option value="Alergia al gluten">Alergia al gluten / celiaquía</option>
                    <option value="Otra">Otra (especificar abajo)</option>
                </select>
            </div>

            <div class="campo">
                <label for="detalle-restriccion">Cuéntanos más (opcional)</label>
                <textarea id="detalle-restriccion" rows="3" placeholder="Ej: soy alérgico al maní, prefiero sin azúcar añadida, etc."></textarea>
            </div>
        </fieldset>

        <fieldset>
            <legend>5. Comentario adicional</legend>
            <div class="campo">
                <textarea id="comentario" rows="3" placeholder="¿Alguna instrucción especial para tu postre?"></textarea>
            </div>
        </fieldset>

        <button type="button" class="Boton">Enviar pedido personalizado</button>
    </form>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\adso\proyectoadso\resources\views/personalizar.blade.php ENDPATH**/ ?>