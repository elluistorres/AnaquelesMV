<?php

namespace App\Http\Controllers;
use App\anaqueles;
use Illuminate\Http\Request;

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
    public function index()
    {
        return view('home');
    }
    public function pruebaf(){
        $anaquel  = anaqueles::where('anaquel','like','A1-24-B')->get();
        return view('prueba',compact('anaquel'));
    }
    public function DatosHome()
{
    $datosAnaquel = anaqueles::all(); // Obtener todos los registros de la tabla "totalvenanaquel"
    return view('home', ['datosAnaquel' => $datosAnaquel]);
}

}
