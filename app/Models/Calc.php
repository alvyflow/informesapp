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

    public function valores_energia_mensual($matriz, $anio, $mes)
    {
        return $this->valores_energia($matriz, $anio, 'mensual', $mes);
    }

    public function valores_energia_usuario_mensualizado(
    array $matriz,
    int $anio,
    string $nombre
    ) 
    {
        $emon = new Emoncms();

        $feedsUsuario = array_filter($matriz, fn($i) => $i['tag'] === $nombre);

        $resultado = [];

        for ($mes = 1; $mes <= 12; $mes++) {

            $fila = [
                'mes' => $mes,
                'autoconsumida' => 0,
                'importada' => 0,
                'exportada' => 0
            ];

            foreach ($feedsUsuario as $feed) {
                $valor = $emon->obtener_dato_temporal($feed['id'], $anio, $mes);

                if ($feed['name'] === 'autoconsumed') {
                    $fila['autoconsumida'] = $valor;
                }
                if ($feed['name'] === 'imported') {
                    $fila['importada'] = $valor;
                }
                if ($feed['name'] === 'exported') {
                    $fila['exportada'] = $valor;
                }
            }

            $resultado[] = $fila;
        }

        return [
            'nombre' => $nombre,
            'anio' => $anio,
            'consumos' => $resultado
        ];
    }

    public function valores_energia_usuario_mes(
        array $matriz,
        int $anio,
        string $nombre,
        int $mes
    ) 
    {
        $emon = new Emoncms();

        $feedsUsuario = array_filter($matriz, fn($i) => $i['tag'] === $nombre);

        $fila = [
            'mes' => $mes,
            'cups' => $nombre,
            'autoconsumida' => 0,
            'importada' => 0,
            'exportada' => 0
        ];

        foreach ($feedsUsuario as $feed) {
            $valor = $emon->obtener_dato_temporal($feed['id'], $anio, $mes);

            if ($feed['name'] === 'autoconsumed') {
                $fila['autoconsumida'] = $valor;
            }
            if ($feed['name'] === 'imported') {
                $fila['importada'] = $valor;
            }
            if ($feed['name'] === 'exported') {
                $fila['exportada'] = $valor;
            }
        }

        return [
            'nombre' => $nombre,
            'anio' => $anio,
            'consumos' => [$fila]
        ];
    }

        /*public function valores_energia_usuario($matriz, $anio, $identificador, $nombre, $mes = null)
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
        }*/
    
    /*public function calcularEnergiaUsuario
        (
            array $matriz,
            string $usuario,
            int $anio,
            ?int $mes = null
        ): array 
        {
            $emon = new Emoncms();

            $resultado = [
                'id' => null,
                'cups' => $usuario,
                'autoconsumida' => [],
                'importada' => [],
                'exportada' => []
            ];

            $feedsUsuario = array_filter($matriz, fn($item) =>
                $item['tag'] === $usuario
            );

            foreach ($feedsUsuario as $feed) {

                $tipo = $feed['name']; // autoconsumed | imported | exported
                $id   = $feed['id'];

                if ($resultado['id'] === null) {
                    $resultado['id'] = $id;
                }

                // 🔁 ANUAL o MENSUAL
                $datos = is_null($mes)
                    ? $emon->obtener_energia_usuario($id, $anio)
                    : $emon->obtener_dato_temporal($id, $anio, $mes);

                if ($tipo === 'autoconsumed') {
                    $resultado['autoconsumida'] = $datos;
                }

                if ($tipo === 'imported') {
                    $resultado['importada'] = $datos;
                }

                if ($tipo === 'exported') {
                    $resultado['exportada'] = $datos;
                }
            }

            return $resultado;
        }*/

    }




