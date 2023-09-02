<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\of_usuario;
use Illuminate\Support\Facades\DB;

class TestController extends Controller
{
    

    public function mostrarCotizacion($anaquel)
{
    $cotizaciones = DB::table('ANAQ.ANAQUELESMV')->where('LOCALIZ', $anaquel)->get();
    return view('cotizacion', ['cotizaciones' => $cotizaciones]);
}
    public function inicio() {
        return view('anaqueles');
    }
    
    public function abrirModal()
    {
        return view('prueba'); // Retorna la vista del modal
    }
}
