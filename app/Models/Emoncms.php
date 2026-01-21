<?php

namespace App\Models;

use GuzzleHttp\Exception\RequestException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;

class Emoncms extends Model
{
    protected $inicioURL = "https://sensores.kemendi.org/feed";
    protected $key = "2fb7ea450af1318f6c3eaf327f4c65ad";

    public function obtener_matriz_usuarios($url, $llavesDeseadas)
    {
        try{
            $response = Http::get($url);

            if (!$response->failed())
            {
                $datos = json_decode($response->getBody(), true);
                    return array_map(function($subArray) use ($llavesDeseadas) {
                        return array_intersect_key($subArray, array_flip($llavesDeseadas));
                        }, $datos);
             }
            else {
                return 'Error al decodificar JSON';        
            }
         
        }catch (RequestException $e) {
            return 'Error en la solicitud: ' . $response->getStatusCode();
        }
    }

    public function obtener_dato_temporal($id, $anio, $mes = 0)
    {
        try {
            $total = 0;

            $inicioURL = $this->inicioURL; // https://sensores.kemendi.org/feed
            $key = $this->key;

            if ($mes == 0) {

                $anioSiguiente = $anio + 1;

                $url = $inicioURL . "/data.json?id=" . $id .
                    "&start=01-01-$anio" .
                    "&end=01-01-$anioSiguiente" .
                    "&interval=3600&average=0&timeformat=unix&skipmissing=0&limitinterval=1&delta=1" .
                    "&apikey=" . $key;

            } else {

                $mes_siguiente = ($mes == 12) ? 1 : $mes + 1;
                $anio_siguiente = ($mes == 12) ? $anio + 1 : $anio;

                $url = $inicioURL . "/data.json?id=" . $id .
                    "&start=01-$mes-$anio" .
                    "&end=01-$mes_siguiente-$anio_siguiente" .
                    "&interval=3600&average=0&timeformat=unix&skipmissing=0&limitinterval=1&delta=1" .
                    "&apikey=" . $key;
            }

            $response = Http::get($url);

            if ($response->failed()) {
                return 0;
            }

            $datos = json_decode($response->getBody(), true);

            foreach ($datos as $item) {
                $total += $item[1] ?? 0;
            }

            return $total;
        }
        catch (\Exception $e) {
            return 0;
        }
    }

        
    public function obtener_energia_usuario($id, $anio, $mes=0)
    {
        $inicioURL = $this->inicioURL;
        $key = $this->key;
        $i=0;
        $consumoUsuario=[];
        if($mes==0)
        {
            $anioSiguiente=$anio+1;
            $fecha = strval($id) . "&start=01-01-" . strval($anio) . "&end=01-01-" . strval($anioSiguiente);
            $finURL = "&interval=3600&average=0&timeformat=unix&skipmissing=0&limitinterval=1&delta=1&apikey=" . $key;
        }else
        {
            ($mes==12)? $mesSiguiente=1 : $mesSiguiente=$mes + 1;
            ($mes==12)? $anioSiguiente=$anio+1 : $anioSiguiente=$anio;
            $fecha = strval($id) . "&start=01-" . strval($mes) . "-" . strval($anio) . "&end=01-" . strval($mesSiguiente) . "-" . strval($anioSiguiente);
            $finURL = "&interval=3600&average=0&timeformat=unix&skipmissing=0&limitinterval=1&delta=1&apikey=" . $key;
        }

        $url = $inicioURL . $fecha . $finURL;
        $response = Http::get($url);


        if ($response->getStatusCode() === 200) {
            $datos = json_decode($response->getBody(), true);

            foreach ($datos as $item) {
                // Accedemos al valor en la segunda posición, que es 'value'
                $consumoUsuario[$i] = [
                    "hora" => date('H',intval($item[0])),
                    "dia" => date('d',intval($item[0])),
                    "energia" => $item[1] ?? 0
                ];
                $i++ ;
            }

            return $consumoUsuario;

        } else {
            throw new \Exception('Error en la solicitud: ' . $response->getStatusCode());
        }
    }

    public function obtener_medias_horas($datos)
    {
        $sumas = []; // Para guardar las sumas
    
        foreach( $datos as $item ) {
            $hora = $item['hora']; //guardamos las horas en un array
            $energia = $item['energia']; //guardamos la energía en otro array
    
            if (!isset($sumas[$hora])) {
                $sumas[$hora] = 0;
                $cuenta[$hora] = 0;
            }
            $sumas[$hora] += $energia;
            ($energia==0) ? :$cuenta[$hora]++;
        }
    
        $medias = [];
        foreach ($sumas as $hora => $suma) {
            $medias[$hora] = ($cuenta[$hora]!=0)?$suma / $cuenta[$hora] : 0;
        }
        ksort($medias);
        $medias_final = [];
        foreach ($medias as $hora => $consumo) {
            $medias_final[] = ["hora" => $hora, "energia" =>$consumo];
        }
    
        return $medias_final;
    }

    public function obtener_medias_dias($datos)
    {
        $sumas = []; // Para guardar las sumas
    
        foreach( $datos as $item ) {
            $dia = $item['dia']; //guardamos las horas en un array
            $energia = $item['energia']; //guardamos la energía en otro array
    
            if (!isset($sumas[$dia])) {
                $sumas[$dia] = 0;
                $cuenta[$dia] = 0;
            }
            $sumas[$dia] += $energia;
        }
    
        ksort($sumas);
    
        return $sumas;
    }
}
