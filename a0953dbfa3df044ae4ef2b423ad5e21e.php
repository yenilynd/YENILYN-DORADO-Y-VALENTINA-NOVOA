<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sweety Bites - <?php echo $__env->yieldContent('titulo'); ?></title>

    <!-- Hoja de estilos externa -->
    <link rel="stylesheet" href="<?php echo e(asset('css/estilos.css')); ?>">

    <!-- Espacio opcional para que cada vista agregue contenido extra en el <head> -->
    <?php echo $__env->yieldContent('head'); ?>
</head>
<body>

    <!-- ENCABEZADO -->
    <header class="Barra-navegacion">
        <a href="/inicio">
            <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo Sweety Bites" class="logo">
        </a>

        <nav class="enlaces" aria-label="Navegación principal">
            <a href="/inicio" class="<?php echo e(request()->is('/') || request()->is('inicio') ? 'activo' : ''); ?>">Inicio</a>
            <a href="/productos" class="<?php echo e(request()->is('productos') ? 'activo' : ''); ?>">Productos</a>
            <a href="/nosotros" class="<?php echo e(request()->is('nosotros') ? 'activo' : ''); ?>">Nosotros</a>
            <a href="#contacto">Contacto</a>
        </nav>

        <!-- Iconos decorativos (aún sin funcionalidad) -->
        <div class="iconos" aria-hidden="true">
            <span class="icono">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </span>
            <span class="icono">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="8" r="4"></circle><path d="M4 21c0-4 4-6 8-6s8 2 8 6"></path></svg>
            </span>
            <span class="icono">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                <span class="cart-contador">0</span>
            </span>
        </div>
    </header>

    <!-- CONTENIDO PRINCIPAL: cada vista hija llena este espacio -->
    <main>
        <?php echo $__env->yieldContent('contenido'); ?>
    </main>

    <!-- PIE DE PÁGINA -->
    <footer id="contacto">
        <div class="footer-grid">
            <div class="footer-contacto">
                <h4>Contacto</h4>
                <p>📞 +57 325 941 3204</p>
                <p>✉️ SweetyBites@gmail.com</p>
                <p>📍 Cali, Colombia</p>
            </div>

            <div class="footer-social">
                <h4>Síguenos</h4>
                <div class="redes">
                    <a href="#" aria-label="Instagram">IG</a>
                    <a href="#" aria-label="TikTok">TT</a>
                    <a href="#" aria-label="Facebook">FB</a>
                    <a href="#" aria-label="WhatsApp">WA</a>
                </div>
            </div>

            <div class="footer-legal">
                <h4>Información legal</h4>
                <p>Términos y condiciones</p>
                <p>Política de privacidad</p>
            </div>
        </div>

        <div class="footer-bottom">
            <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo">
            <span>Sweety Bites</span>
        </div>
        <p class="footer-legal-texto">Sistema de administración de productos - 2026</p>
    </footer>

</body>
</html>
<?php /**PATH C:\adso\proyectoadso\resources\views/layouts/app.blade.php ENDPATH**/ ?>