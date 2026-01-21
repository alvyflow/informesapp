<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;


class Usuarios extends Model
{
    public function obtener_etiquetas_unicas($url, $llavesDeseadas)
    {
  
        $response = Http::get($url);
        $response_json = $response->json();
        //Verificar si es correcta
        if (!$response->failed())
            {
            if ($response->json() !== null) {
                // coge sólo los valores de la descripción del nodo
                $cups = array_column($response_json, 'tag');
                // hacemos una array con los que no se repiten
                $cups_unicos = array_unique($cups);

            } else {
                // Maneja el error de decodificación
                return 'Error al decodificar JSON';
            }
        } else {
            // Maneja el error de la solicitud
            return 'Error en la solicitud: ' . $response->getStatusCode();
        }
        return $cups_unicos;
    }
}
