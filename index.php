<?php
$titulo = 'Innovacion Tech';
require __DIR__ . '/template/encabezado.php';
require __DIR__ . '/template/menu_superior.php';
?>
<main class="container flex-grow-1 py-5">
    <?php require __DIR__ . '/template/productos.php'; ?>

    <section class="zona-comentarios mt-5 pt-3" aria-labelledby="titulo-comentarios">
        <h2 id="titulo-comentarios" class="titulo-seccion">Comentarios</h2>
        <p class="subtitulo">Cuéntanos qué te parecen nuestros productos.</p>
        <?php require __DIR__ . '/template/form_comentarios.php'; ?>
    </section>
</main>
<?php require __DIR__ . '/template/pie.php'; ?>