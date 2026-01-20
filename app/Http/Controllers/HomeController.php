<?php

namespace App\Http\Controllers;
use App\anaqueles;
use Illuminate\Http\Request;

// app/Http/Controllers/HomeController.php: controla el dashboard autenticado y pruebas basicas
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    // Ruta habitual /home: muestra la vista principal de dashboard
    public function index()
    {
        return view('home');
    }
    // Ruta de prueba: carga anaquel especifico y muestra la vista prueba
    public function pruebaf(){
        $anaquel  = anaqueles::where('anaquel','like','A1-24-B')->get();
        return view('prueba',compact('anaquel'));
    }
    // Ruta datos home: obtiene todos los anaqueles y renderiza home con el dataset completo
    public function DatosHome()
{
    $datosAnaquel = anaqueles::all(); // Obtener todos los registros de la tabla "totalvenanaquel"
    return view('home', ['datosAnaquel' => $datosAnaquel]);
}

}
