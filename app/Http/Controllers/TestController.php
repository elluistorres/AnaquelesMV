<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\of_usuario;
use Illuminate\Support\Facades\DB;

class TestController extends Controller
{
    public function testConnection()
    {
        try {
            $usuarios = of_usuario::take(10)->get();
            return view('prueba', compact('usuarios'));

        } catch (\Exception $e) {
            return "Error de conexión: " . $e->getMessage();
        }
    }
    
    public function mostrarCotizacion($anaquel)
{
    $cotizaciones = DB::table('ANAQ.ANAQUELESMV')->where('LOCALIZ', $anaquel)->get();
    return view('cotizacion', ['cotizaciones' => $cotizaciones]);
}

    
    
    
    
    
    
    
    public function inicio() {
        return view('anaqueles');
    }
    public function mostrarmapa()
    {
        $cotizaciones = DB::table('dbo.OF_USUARIO')->get();
        return view('tablamap', ['cotizaciones' => $cotizaciones]);
    }
}
