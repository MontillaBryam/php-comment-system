<?php

// Solo las dos páginas y el archivo de estilos se pueden abrir desde el navegador.
$ruta = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($ruta) {
    case '/':
    case '/index.php':
        require __DIR__ . '/index.php';
        break;
    case '/comentarios.php':
        require __DIR__ . '/comentarios.php';
        break;
    case '/assets/css/estilos.css':
        // false = el servidor de PHP entrega el archivo tal cual, con su tipo correcto
        return false;
    default:
        http_response_code(404);
        echo 'Página no encontrada.';
}