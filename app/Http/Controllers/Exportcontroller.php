<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Excel;
use App\anaqueles8020model;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;


class Exportcontroller extends Controller
{
    public function exportar()
    {
        // Obtén los datos de tu modelo anaqueles8020model
        $data = anaqueles8020model::all();
    
        // Crea el archivo Excel
        Excel::create('anaqueles8020', function($excel) use ($data) {
            $excel->sheet('hoja1', function($sheet) use ($data) {
                $sheet->fromArray($data);
    
                $sheet->setColumnFormat(array(
                    'B' => '0.00', // Formato de número
                  ));                
                
          //congelar la primera fila
                $sheet->freezeFirstRow();
            });
        })->export('xlsx'); // Puedes cambiar el formato de archivo según tus necesidades
    
        return redirect()->route('/generapdf'); // Redirige de nuevo a la vista
    }
    
}


