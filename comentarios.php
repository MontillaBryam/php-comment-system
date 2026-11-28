<?php
session_start();

require_once __DIR__ . '/app/comentarios_bk.php';
require_once __DIR__ . '/app/comentarios_lista.php';

$objComentarios = new Comentarios();

// Los formularios de Inicio y Comentarios envían sus datos a esta página.
// Se procesa antes de imprimir cualquier HTML para poder redirigir.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = $objComentarios->processForm();

    if ($resultado['ok']) {
        $_SESSION['flash_ok'] = 'Comentario publicado correctamente.';
    } else {
        $_SESSION['flash_errores'] = $resultado['errores'];
        $_SESSION['flash_viejos']  = $resultado['viejos'];
    }

    // POST -> Redirect -> GET: así F5 no reenvía el formulario
    header('Location: comentarios.php#lista');
    exit;
}

// Mensajes de una sola vez (flash)
$mensajeOk = $_SESSION['flash_ok'] ?? '';
$errores   = $_SESSION['flash_errores'] ?? array();
$viejos    = $_SESSION['flash_viejos'] ?? array();
unset($_SESSION['flash_ok'], $_SESSION['flash_errores'], $_SESSION['flash_viejos']);

// Datos para la lista
$lista       = new ComentariosLista();
$comentarios = $lista->leer();
$total       = $lista->contar();

$titulo = 'Comentarios';
require __DIR__ . '/template/encabezado.php';
require __DIR__ . '/template/menu_superior.php';
?>
<main class="container flex-grow-1 py-5">
    <div class="zona-comentarios">
        <h1 class="titulo-seccion">Comentarios</h1>
        <p class="subtitulo">Deja tu opinión y mira lo que dicen los demás.</p>

        <?php if ($mensajeOk) { ?>
            <div class="alert alert-success" role="status"><?php echo htmlspecialchars($mensajeOk); ?></div>
        <?php } ?>

        <?php echo $objComentarios->getForm(true, $errores, $viejos); ?>

        <div id="lista">
            <?php require __DIR__ . '/template/lista_comentarios.php'; ?>
        </div>
    </div>
</main>
<?php require __DIR__ . '/template/pie.php'; ?>