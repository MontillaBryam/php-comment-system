<?php
$titulo = 'Comentarios';
require __DIR__ . '/template/encabezado.php';
require __DIR__ . '/template/menu_superior.php';
?>
<main class="container flex-grow-1 py-5">
    <div class="mx-auto" style="max-width: 44rem">
        <h1>Comentarios</h1>
        <?php
        require __DIR__ . '/template/form_comentarios.php';
        require_once __DIR__ . '/app/comentarios_bk.php';

        // Los formularios de Inicio y Comentarios envían sus datos a esta página.
        $objComentarios = new Comentarios();
        $objComentarios->processForm();

        require_once __DIR__ . '/app/comentarios_lista.php';
        $lista = new ComentariosLista();
        $comentarios = $lista->leer();
        $total = $lista->contar();
        require __DIR__ . '/template/lista_comentarios.php';
        ?>
    </div>
</main>
<?php require __DIR__ . '/template/pie.php'; ?>
