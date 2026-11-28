<?php

class Comentarios
{
    function getForm($mostrar)
    {
        if ($mostrar) {
            return require __DIR__ . '/../template/form_comentarios.php';
        }

        return '';
    }

    function processForm()
    {
        // El botón «Publicar comentarios» envía el campo publicar por POST.
        if (isset($_POST['publicar'])) {
            // TODO: validar nombre y comentario y guardar el registro en el archivo de texto.
            // Esta salida temporal permite comprobar qué datos llegaron del formulario.
            echo htmlspecialchars(print_r($_POST, true), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }
    }
}
