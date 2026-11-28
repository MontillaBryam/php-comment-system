<?php $paginaActual = basename($_SERVER['SCRIPT_NAME']); ?>
<nav class="navbar barra" aria-label="Navegación principal">
    <div class="container gap-2">
        <a class="navbar-brand" href="index.php">
            <span class="marca" aria-hidden="true">T</span>
            Innovacion Tech
        </a>

        <div class="d-flex gap-1 ms-auto">
            <a class="enlace <?= $paginaActual === 'index.php' ? 'activo' : '' ?>"
               href="index.php"
               <?= $paginaActual === 'index.php' ? 'aria-current="page"' : '' ?>>Inicio</a>
            <a class="enlace <?= $paginaActual === 'comentarios.php' ? 'activo' : '' ?>"
               href="comentarios.php"
               <?= $paginaActual === 'comentarios.php' ? 'aria-current="page"' : '' ?>>Comentarios</a>
        </div>
    </div>
</nav>