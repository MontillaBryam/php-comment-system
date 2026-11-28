<?php
// Autor: Hadi
// Parte 2: Mostrar datos y contador

class ComentariosLista
{
    private $archivo;

    public function __construct()
    {
        $this->archivo = __DIR__ . '/../comments.txt';
    }

    // Formato de cada linea: nombre|fecha|comentario
    public function leer()
    {
        $comentarios = array();

        if (!file_exists($this->archivo)) {
            return $comentarios;
        }

        $lineas = file($this->archivo);

        foreach ($lineas as $linea) {
            $linea = trim($linea);

            if ($linea == '') {
                continue;
            }

            $partes = explode('|', $linea, 3);

            if (count($partes) < 3) {
                continue;
            }

            $comentario = array(
                'nombre' => $partes[0],
                'fecha' => $partes[1],
                'texto' => $partes[2]
            );

            // se pone al inicio para que el mas nuevo salga primero
            array_unshift($comentarios, $comentario);
        }

        return $comentarios;
    }

    public function contar()
    {
        $comentarios = $this->leer();
        $total = 0;

        foreach ($comentarios as $c) {
            $total = $total + 1;
        }

        return $total;
    }
}
