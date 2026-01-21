<?php

namespace App\Http\Controllers;

use App\Models\Calc;
use App\Models\Emoncms;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class EmoncmsController extends Controller
{
    protected $inicioURL = "https://sensores.kemendi.org/feed";
    protected $key = "2fb7ea450af1318f6c3eaf327f4c65ad";

    public function create_report_temporal(Request $request)
    {
        $anio = $request->anio;
        $mes = $request->mes ?? 0;
        ($mes == 0) 
            ?$identificador="anual" 
            :$identificador="mensual";
        $anioSiguiente = $anio + 1;
        $url = $this->inicioURL . "/list.json?meta=1&apikey=" . $this->key;

        $reportAnualModel = new Emoncms();
        $calcModel = new Calc();

        try {
            // Obtener matriz de usuarios
            $matrizGenerada = $reportAnualModel->obtener_matriz_usuarios($url, ['id', 'name', 'tag']);
            ($mes == 0)
                ?$datosTemporales = $calcModel->valores_energia($matrizGenerada, $anio, $identificador)
                :$datosTemporales = $calcModel->valores_energia($matrizGenerada, $anio, $identificador, $mes);
            
            // Generar el PDF con los datos obtenidos
            $data_pdf = ['consumos' => $datosTemporales];

            $pdf = Pdf::loadView('pdf.report', $data_pdf);
    
            return $pdf->download('itsolutionstuff.pdf');

        }
        catch (\Exception $e) {
            return "Error: " . $e->getMessage() .
                " | Código: " . $e->getCode() .
                " | Archivo: " . $e->getFile() .
                " | Línea: " . $e->getLine() .
                " | Traza: " . $e->getTraceAsString(); // Manejar errores
        }
    }

    public function create_report_temporal_user(Request $request)
    {
        $anio = $request->anio;
        $mes = $request->mes ?? 0;
        $usuario = $request->usuario; // CUPS / tag

        $identificador = ($mes == 0) ? 'anual' : 'mensual';

        $url = $this->inicioURL . "/list.json?meta=1&apikey=" . $this->key;

        $emon = new Emoncms();
        $calc = new Calc();

        try {
            $matriz = $emon->obtener_matriz_usuarios($url, ['id', 'name', 'tag']);
            dd($usuario);

            // 🔥 SI ES ANUAL → mensualizado
            if ($identificador === 'anual') {
                $datos = $calc->valores_energia_usuario_mensualizado(
                    $matriz,
                    $anio,
                    $usuario
                );
            }
            // 🔥 SI ES MENSUAL → detalle horario
            else {
                $datos = $calc->valores_energia_usuario(
                    $matriz,
                    $anio,
                    'mensual',
                    $usuario,
                    $mes
                );
            }
            dd($datos);


            return Pdf::loadView('pdf.report_usuario', [
                'consumos'     => $datos['consumos'],
                'nombre'       => $usuario,
                'anio'         => $anio,
                'mes'          => $mes ?? null,
                'identificador'=> $identificador
            ])->download("informe_{$usuario}_{$anio}.pdf");

        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }


    public function valores_energia_usuario_graf($matriz, $anio, $identificador, $nombre, $mes = null)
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

    public function valores_energia_usuario(
    array $matriz,
    int $anio,
    string $identificador,
    string $usuarioTag,
    ?int $mes = null) 
    {
        $emon = new Emoncms();

        // Filtramos SOLO los feeds del usuario
        $feedsUsuario = array_filter($matriz, function ($item) use ($usuarioTag) {
            return $item['tag'] === $usuarioTag;
        });

        if (empty($feedsUsuario)) {
            return [];
        }

        // Si es MENSUAL → un solo bloque
        if ($identificador === 'mensual') {

            $resultado = [
                'mes' => $mes,
                'autoconsumida' => 0,
                'importada' => 0,
                'exportada' => 0
            ];

            foreach ($feedsUsuario as $feed) {
                $valor = $emon->obtener_dato_temporal($feed['id'], $anio, $mes);

                if ($feed['name'] === 'autoconsumed') {
                    $resultado['autoconsumida'] = $valor;
                }
                if ($feed['name'] === 'imported') {
                    $resultado['importada'] = $valor;
                }
                if ($feed['name'] === 'exported') {
                    $resultado['exportada'] = $valor;
                }
            }

            return [$resultado];
        }

        // 🔥 SI ES ANUAL → DESGLOSAMOS POR MESES
        $resultadoAnual = [];

        for ($m = 1; $m <= 12; $m++) {

            $filaMes = [
                'mes' => $m,
                'autoconsumida' => 0,
                'importada' => 0,
                'exportada' => 0
            ];

            foreach ($feedsUsuario as $feed) {
                $valor = $emon->obtener_dato_temporal($feed['id'], $anio, $m);

                if ($feed['name'] === 'autoconsumed') {
                    $filaMes['autoconsumida'] = $valor;
                }
                if ($feed['name'] === 'imported') {
                    $filaMes['importada'] = $valor;
                }
                if ($feed['name'] === 'exported') {
                    $filaMes['exportada'] = $valor;
                }
            }

            $resultadoAnual[] = $filaMes;
        }

        return $resultadoAnual;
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
}
