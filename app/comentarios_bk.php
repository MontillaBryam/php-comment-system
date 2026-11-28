<?php
// Guarda los comentarios en data/comentarios.txt
// Formato: un registro JSON por comentario, separados por ####
// El total se guarda aparte en data/contador.txt

class Comentarios
{
    private $archivo;
    private $rutaContador;
    private $separador = '####';

    public function __construct()
    {
        $carpeta = __DIR__ . '/../data';
        $this->archivo = $carpeta . '/comentarios.txt';
        $this->rutaContador = $carpeta . '/contador.txt';
    }

    function getForm($mostrar, $errores = array(), $viejos = array())
    {
        if (!$mostrar) {
            return '';
        }

        ob_start();
        require __DIR__ . '/../template/form_comentarios.php';
        return ob_get_clean();
    }

    // Devuelve array('ok' => bool, 'errores' => array, 'viejos' => array)
    function processForm()
    {
        $resultado = array('ok' => false, 'errores' => array(), 'viejos' => array());

        // El botón «Publicar comentarios» envía el campo publicar por POST.
        if (!isset($_POST['publicar'])) {
            return $resultado;
        }

        // Se reemplazan los #### para que nadie rompa el separador del archivo
        $nombre = preg_replace('/#{4,}/', '###', trim($_POST['nombre'] ?? ''));
        $texto  = preg_replace('/#{4,}/', '###', trim($_POST['comentario'] ?? ''));

        $resultado['viejos'] = array('nombre' => $nombre, 'comentario' => $texto);

        if (mb_strlen($nombre) < 2 || mb_strlen($nombre) > 50) {
            $resultado['errores'][] = 'El nombre debe tener entre 2 y 50 caracteres.';
        }

        if (mb_strlen($texto) < 3 || mb_strlen($texto) > 500) {
            $resultado['errores'][] = 'El comentario debe tener entre 3 y 500 caracteres.';
        }

        if (!empty($resultado['errores'])) {
            return $resultado;
        }

        if ($this->guardar($nombre, $texto)) {
            $resultado['ok'] = true;
            $resultado['viejos'] = array();
        } else {
            $resultado['errores'][] = 'No se pudo guardar el comentario. Intenta de nuevo.';
        }

        return $resultado;
    }

    private function guardar($nombre, $texto)
    {
        $carpeta = dirname($this->archivo);
        if (!is_dir($carpeta) && !mkdir($carpeta, 0775, true)) {
            return false;
        }

        // c+ = lee y escribe, crea el archivo si no existe
        $f = fopen($this->archivo, 'c+');
        if (!$f) {
            return false;
        }

        // Bloqueo exclusivo: evita que dos envíos simultáneos se pisen
        if (!flock($f, LOCK_EX)) {
            fclose($f);
            return false;
        }

        // Se cuentan los registros que ya existen para calcular el nuevo id
        $contenido = stream_get_contents($f);
        $registros = array_filter(explode($this->separador, $contenido), function ($r) {
            return trim($r) !== '';
        });
        $id = count($registros) + 1;

        $registro = json_encode(array(
            'id'         => $id,
            'nombre'     => $nombre,
            'comentario' => $texto,
            'fecha'      => date('Y-m-d H:i:s')
        ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        // Se agrega al final, sin reescribir todo el archivo
        fseek($f, 0, SEEK_END);
        $ok = fwrite($f, $registro . $this->separador . PHP_EOL) !== false;
        fflush($f);

        // El contador se actualiza mientras el archivo sigue bloqueado
        if ($ok) {
            file_put_contents($this->rutaContador, $id, LOCK_EX);
        }

        flock($f, LOCK_UN);
        fclose($f);

        return $ok;
    }
}