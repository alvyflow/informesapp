<?php

namespace App\Http\Controllers;

use App\Models\Usuarios;
use Illuminate\Http\Request;

class ViewController extends Controller
{
    protected $inicioURL = "https://sensores.kemendi.org/feed";
    protected $key = "2fb7ea450af1318f6c3eaf327f4c65ad";
    
    public function community_summary()
    {
        // Construir la URL con parámetros
        $url = $this->inicioURL . "/list.json?meta=1&apikey=" . $this->key;
        $reportAnualModel = new Usuarios();
        $cups_unicos = $reportAnualModel->obtener_etiquetas_unicas($url, ['tag']);
        return view('dashboard', ['datos'=>$cups_unicos]);
     
    }
    public function results()
    {
        return view('results');
    }
}
