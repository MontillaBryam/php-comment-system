<?php
// Autor: Hadi
// Coautor: Dioys 
// Parte 2: Mostrar datos y contador (formato del maestro: registros JSON separados por ####)

class ComentariosLista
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

    // mostrar los datos
    // Devuelve los comentarios, el más nuevo primero.
    // Cada elemento: array('id', 'nombre', 'fecha', 'texto')
    public function leer()
    {
        if (!is_file($this->archivo)) {
            return array();
        }

        $f = fopen($this->archivo, 'r');
        if (!$f) {
            return array();
        }

        // Bloqueo compartido: espera si alguien está escribiendo
        flock($f, LOCK_SH);
        $data = stream_get_contents($f);
        flock($f, LOCK_UN);
        fclose($f);

        $data = explode($this->separador, $data);

        // Después del último #### queda un elemento vacío, se quita
        if (count($data) > 0 && trim(end($data)) === '') {
            array_pop($data);
        }

        $comentarios = array();

        foreach ($data as $registro) {
            $registro = json_decode(trim($registro), true);

            // Si algún registro está dañado, se omite
            if (!is_array($registro)) {
                continue;
            }

            $comentarios[] = array(
                'id'     => $registro['id'] ?? 0,
                'nombre' => $registro['nombre'] ?? '',
                'fecha'  => $registro['fecha'] ?? '',
                'texto'  => $registro['comentario'] ?? ''
            );
        }

        // muestra el mas nuevo primero
        return array_reverse($comentarios);
    }

    // Total de comentarios, leido del archivo contador
    public function contar()
    {
        if (!is_file($this->rutaContador)) {
            // Si no existe, se calcula una vez y se crea (como en el video)
            $total = count($this->leer());

            if (is_dir(dirname($this->rutaContador))) {
                file_put_contents($this->rutaContador, $total, LOCK_EX);
            }
            return $total;
        }
        return (int) trim(file_get_contents($this->rutaContador));
    }
}