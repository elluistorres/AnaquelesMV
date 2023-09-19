<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\of_usuario;
use App\anaqueles8020model;
use Illuminate\Support\Facades\DB;

class TestController extends Controller
{
    

    public function mostrarCotizacion($anaquel)
{
    $cotizaciones = DB::table('ANAQ.ANAQUELESMV')->where('LOCALIZ', $anaquel)->get();
    return view('cotizacion', ['cotizaciones' => $cotizaciones]);
}
public function pdf()
{
    // Recupera todos los registros de la tabla utilizando el modelo
    $resultados = Anaqueles8020Model::all();

    // Consulta la suma total de la columna totalvenanaquel
    $sumaTotal = Anaqueles8020Model::select(DB::raw('SUM(totalvenanaquel) as suma_totalvenanaquel'))
        ->first();

    // Pasa los resultados y la suma total a la vista
    return view('genera_pdf', ['resultados' => $resultados, 'sumaTotal' => $sumaTotal->suma_totalvenanaquel]);
}



}
