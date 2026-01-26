<?php

namespace App\Http\Controllers;

use App\Models\Calc;
use App\Models\Emoncms;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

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
                :$datosTemporales = $calcModel->valores_energia_mensual($matrizGenerada, $anio, $mes);
            
            // Generar el PDF con los datos obtenidos
            $data_pdf = ['consumos' => $datosTemporales];

            try {
                $filename = ($mes == 0) 
                    ? "informe_comunidad_{$anio}.pdf"
                    : "informe_comunidad_{$anio}_{$mes}.pdf";
                
                $pdf = Pdf::loadView('pdf.report', $data_pdf);
                return $pdf->download($filename);
            } catch (\Exception $pdfError) {
                Log::error('Error en generación de PDF - create_report_temporal', [
                    'mensaje' => $pdfError->getMessage(),
                    'código' => $pdfError->getCode(),
                    'archivo' => $pdfError->getFile(),
                    'línea' => $pdfError->getLine(),
                    'año' => $anio,
                    'mes' => $mes
                ]);
                return response()->json([
                    'error' => 'Error al generar el PDF. Por favor, intente nuevamente.',
                    'detalles' => $pdfError->getMessage()
                ], 500);
            }

        }
        catch (\Exception $e) {
            Log::error('Error en create_report_temporal', [
                'mensaje' => $e->getMessage(),
                'código' => $e->getCode(),
                'archivo' => $e->getFile(),
                'línea' => $e->getLine(),
                'año' => $anio
            ]);
            return response()->json([
                'error' => 'Error al procesar el informe.',
                'detalles' => $e->getMessage()
            ], 500);
        }
    }

   public function create_report_temporal_user(Request $request)
    {
        $request->validate([
            'usuario' => 'required|string',
            'anio'    => 'required|integer',
            'mes'     => 'nullable|integer|min:0|max:12',
        ]);

        \Carbon\Carbon::setLocale('es');

        $anio = $request->anio;
        $mes = $request->mes ?? 0;
        $usuario = $request->usuario; // CUPS / tag

        $identificador = ($mes == 0) ? 'anual' : 'mensual';

        $url = $this->inicioURL . "/list.json?meta=1&apikey=" . $this->key;

        $emon = new Emoncms();
        $calc = new Calc();

        try {
            $matriz = $emon->obtener_matriz_usuarios($url, ['id', 'name', 'tag']);

            // 🔥 SI ES ANUAL → mensualizado (12 filas)
            if ($identificador === 'anual') {
                $datos = $calc->valores_energia_usuario_mensualizado(
                    $matriz,
                    $anio,
                    $usuario
                );
            }
            // 🔥 SI ES MENSUAL → solo la fila del mes (1 fila)
            else {
                $datos = $calc->valores_energia_usuario_mes(
                    $matriz,
                    $anio,
                    $usuario,
                    $mes
                );
            }

            try {
                $mesInt = (int)$mes;
                $nombreMes = ($mesInt > 0 && $mesInt <= 12) ? \Carbon\Carbon::create()->month($mesInt)->translatedFormat('F') : '';
                $filename = ($mesInt == 0)
                    ? "informe_{$usuario}_{$anio}.pdf"
                    : "informe_{$usuario}_{$anio}_{$mesInt}_{$nombreMes}.pdf";
                
                return Pdf::loadView('pdf.report_usuario', [
                    'consumos'     => $datos['consumos'],
                    'nombre'       => $usuario,
                    'anio'         => $anio,
                    'mes'          => $mes ?? null,
                    'identificador'=> $identificador
                ])->download($filename);
            } catch (\Exception $pdfError) {
                Log::error('Error en la generación del PDF', [
                    'mensaje' => $pdfError->getMessage(),
                    'código' => $pdfError->getCode(),
                    'archivo' => $pdfError->getFile(),
                    'línea' => $pdfError->getLine(),
                    'usuario' => $usuario,
                    'año' => $anio,
                    'mes' => $mes
                ]);
                return response()->json([
                    'error' => 'Error al generar el PDF. Por favor, intente nuevamente.',
                    'detalles' => $pdfError->getMessage()
                ], 500);
            }

        } catch (\Exception $e) {
            Log::error('Error en generación de informe', [
                'mensaje' => $e->getMessage(),
                'código' => $e->getCode(),
                'archivo' => $e->getFile(),
                'línea' => $e->getLine(),
                'usuario' => $usuario,
                'año' => $anio
            ]);
            return response()->json([
                'error' => 'Error al procesar los datos del informe.',
                'detalles' => $e->getMessage()
            ], 500);
        }
    }


    public function valores_energia_usuario_mensualizado(Request $request)
    {

        $request->validate([
            'usuario' => 'required|string',
            'anio'    => 'required|integer',
            'mes'     => 'nullable|integer|min:1|max:12',
        ]);

        $emon = new Emoncms();
        $calc = new Calc();

        try {
            $matriz = $emon->obtener_matriz_usuarios(
                config('services.emoncms.url'),
                ['id', 'name', 'tag']
            );

            $consumo = $calc->calcularEnergiaUsuario(
                $matriz,
                $request->usuario,
                $request->anio,
                $request->mes
            );
            \Carbon\Carbon::setLocale('es');

            try {
                return Pdf::loadView('pdf.report_usuario', [
                    'consumos' => [$consumo],
                    'nombre'   => $request->usuario,
                    'anio'     => $request->anio,
                    'mes'      => $request->mes,
                    'identificador' => $request->mes ? 'mensual' : 'anual'
                ])->download(
                    $request->mes
                        ? "informe_{$request->usuario}_{$request->anio}_{$request->mes}.pdf"
                        : "informe_{$request->usuario}_{$request->anio}.pdf"
                );
            } catch (\Exception $pdfError) {
                Log::error('Error en generación de PDF - valores_energia_usuario_mensualizado', [
                    'mensaje' => $pdfError->getMessage(),
                    'código' => $pdfError->getCode(),
                    'archivo' => $pdfError->getFile(),
                    'línea' => $pdfError->getLine(),
                    'usuario' => $request->usuario,
                    'año' => $request->anio,
                    'mes' => $request->mes
                ]);
                return response()->json([
                    'error' => 'Error al generar el PDF. Por favor, intente nuevamente.',
                    'detalles' => $pdfError->getMessage()
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('Error en valores_energia_usuario_mensualizado', [
                'mensaje' => $e->getMessage(),
                'código' => $e->getCode(),
                'archivo' => $e->getFile(),
                'línea' => $e->getLine(),
                'usuario' => $request->usuario,
                'año' => $request->anio
            ]);
            return response()->json([
                'error' => 'Error al procesar los datos del informe.',
                'detalles' => $e->getMessage()
            ], 500);
        }
    }

    // MÉTODOS NO UTILIZADOS ACTUALMENTE


    /*public function valores_energia_usuario(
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
    }*/

    /*public function usuarioMensual(Request $request)
    {
        $request->validate([
            'usuario' => 'required|string',
            'anio'    => 'required|integer',
            'mes'     => 'required|integer|min:1|max:12',
        ]);

        $emon = new Emoncms();
        $calc = new Calc();

        $matriz = $emon->obtener_matriz_usuarios(
            config('services.emoncms.url'),
            ['id', 'name', 'tag']
        );

        $datos = $calc->valores_energia_usuario_mensualizado(
            $matriz,
            $request->anio,
            $request->mes,
            $request->usuario
        );

        return Pdf::loadView('pdf.report_usuario', $datos)
            ->download(
                "informe_{$request->usuario}_{$request->anio}_{$request->mes}.pdf"
            );
    }*/

    /*public function valores_energia_usuario_graf($matriz, $anio, $identificador, $nombre, $mes = null)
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

}
