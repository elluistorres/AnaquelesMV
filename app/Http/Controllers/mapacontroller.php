<?php

namespace App\Http\Controllers;
use App\anaquelesmodel;
use Illuminate\Http\Request;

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
    public function mostrarDato($anaquel) {
        $datosAnaquel = anaquelesmodel::where('anaquel', $anaquel)->firstOrFail();
        return view('data', ['modelo' => $datosAnaquel]);
    }
    public function acabados()
    {
        $datosacabados = anaquelesmodel::whereIn('anaquel', [
            'AA-78-A',
            'AA-78-B',
            'AAE-78-C',
            'AAE-78-D',
            'AAE-78-E',
            'AAE-78-F',
            'AA-78-G',
            'AA-78-H',
            'AAE-78-I',
            'AACI-77-B',
          'AAI-77-C',
          'AAE-77-D',
          'AAE-77-E',
          'AACI-77-A',
          'AA-76-E',
'AA-76-D',
'AA-76-C',
'AA-76-B',
'AAC-76-A',
'AA-75-B',
'AA-75-C',
'AA-75-D',
'AA-75-E',
'AACE-74-F',
'AA-74-E',
'AA-74-D',
'AA-74-C',
'AA-74-B',
'AAC-74-A',
'AA-73-A',
'AA-73-B',
'AA-73-C',
'AA-73-D',
'AAC-71-A',
'AAI-72-G',
'AAI-72-F',
'AAI-72-E',
'AAI-72-D',
'AA-72-C',
'AAI-72-B',
'AAI-71-B',
'AAI-71-C',
'AAI-71-D',
'AA-71-E',
'AACE-72-A',
'AAE-70-F',
'AAE-70-E',
'AA-70-D',
'AA-70-C',
'AA-70-B',
'AAE-70-A',
'AAR-68-A',
'AAR-68-B',
'AACE-69-A',
'AACI-69-B',
'AA-69-C',
'AA-69-D',
'AA-69-E',
'AA-69-F',
'AC-39-E',
'AC-39-D',
'AAE-79-P',
'AAE-79-O',
'AAE-79-Ñ',
'AAE-79-N',
'AAE-79-M',
'AAE-79-LL',
'AAE-79-L',
'AAE-79-K',
'AAI-79-J',
'AAI-79-I',
'AAI-79-H',
'AAI-79-G',
'AAI-79-F',
'AAE-79-E',
'AAE-79-D',
'AAE-79-C',
'AAE-79-B',
'AAE-79-A'

        ])->get();
        return view('acabados', ['datosacabados' => $datosacabados]);
    }
    
}
 
