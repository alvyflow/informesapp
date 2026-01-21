<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Calc extends Model
{
    public function valores_energia($matriz, $anio, $identificador, $mes = null)
    {
        $emon = new Emoncms();

        // Construimos un arreglo indexado por tag (CUPS)
        $resultado = [];

        foreach ($matriz as $item) {
            $tag = $item['tag'];
            $id = $item['id'];
            $tipo = $item['name']; // autoconsumed, imported, exported

            // Creamos estructura base por cada CUPS
            if (!isset($resultado[$tag])) {
                $resultado[$tag] = [
                    'id' => $id,
                    'cups' => $tag,
                    'autoconsumida' => 0,
                    'importada' => 0,
                    'exportada' => 0
                ];
            }

            // Obtenemos valores según tipo
            $valor = ($identificador === 'anual')
                ? $emon->obtener_dato_temporal($id, $anio)
                : $emon->obtener_dato_temporal($id, $anio, $mes);

            if ($tipo === 'autoconsumed') {
                $resultado[$tag]['autoconsumida'] = $valor;
            }

            if ($tipo === 'imported') {
                $resultado[$tag]['importada'] = $valor;
            }

            if ($tipo === 'exported') {
                $resultado[$tag]['exportada'] = $valor;
            }
        }

        // Convertir el mapa en lista
        return array_values($resultado);
    }

    public function valores_energia_usuario($matriz, $anio, $identificador, $nombre, $mes = null)
    {
        $emon = new Emoncms();

        // Inicializar datos para el usuario específico
        $resultado = [
            'id' => null,
            'cups' => $nombre,
            'autoconsumida' => [],
            'importada' => [],
            'exportada' => []
        ];

        // Filtrar solo los items del usuario elegido
        $feedsUsuario = array_filter($matriz, function($item) use ($nombre) {
            return $item['tag'] === $nombre;
        });

        foreach ($feedsUsuario as $feed) {

            $tipo = $feed['name'];   // autoconsumed | imported | exported
            $id   = $feed['id'];

            // Guardamos el ID la primera vez
            if ($resultado['id'] === null) {
                $resultado['id'] = $id;
            }

            // Obtener datos según tipo
            $datosEnergia = ($identificador === "anual")
                ? $emon->obtener_energia_usuario($id, $anio)
                : $emon->obtener_energia_usuario($id, $anio, $mes);

            // Guardar según tipo
            if ($tipo === "autoconsumed") {
                $resultado['autoconsumida'] = $datosEnergia;
            }

            if ($tipo === "imported") {
                $resultado['importada'] = $datosEnergia;
            }

            if ($tipo === "exported") {
                $resultado['exportada'] = $datosEnergia;
            }
        }

        return [
            'consumos' => [$resultado],
            'nombre'   => $nombre
        ];
    }

}
