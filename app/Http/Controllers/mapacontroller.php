<?php

namespace App\Http\Controllers;
use App\anaquelesmodel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class mapacontroller extends Controller
{
    public function mostraranaquel()
    {
        $datosAnaquel = anaquelesmodel::whereIn('anaquel', [
            'A1-24-A',
            'A1-24-B',
            'A1-24-C',
            'A1-24-D',
            'A1-25-B'
        ])->get();
    
        return view('inicio', ['datosAnaquel' => $datosAnaquel]);
    }
}
