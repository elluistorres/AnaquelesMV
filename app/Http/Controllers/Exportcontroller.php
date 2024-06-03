<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Excel;
use App\anaqueles8020model;
use App\anaq_topmodel;


class Exportcontroller extends Controller
{
    public function exportar()
    {
        // Obtén los datos de tu modelo anaqueles8020model
        $data = anaqueles8020model::all();
    
        // Crea el archivo Excel
        Excel::create('anaqueles8020', function($excel) use ($data) {
            $excel->sheet('hoja1', function($sheet) use ($data) {
                // Definir nombres de columna personalizados
                $columnNames = ['ANAQUEL', 'TOTAL VENDIDO', 'PORCENTAJE','ACUMULADO','ABC ANAQUEL'];
                
                // Agrega los nombres de columna a la hoja de cálculo
                $sheet->appendRow($columnNames);
    
                // Agrega los datos desde la colección
                foreach ($data as $row) {
                    $sheet->appendRow($row->toArray());
                }
    
                // Congela la primera fila
                $sheet->freezeFirstRow();
            });
        })->export('xlsx'); // Formato de exportación
    
        return redirect()->route('/generapdf'); // Redirige de nuevo a la vista
    } 
//Exportacion de cotización
public function exportarcotizacion($LOCALIZ)
{
    // Obtiene los datos de la cotización
    $cotizacion = DB::table('ANAQ.ANAQUELESMV')
        ->select('B1_COD', 'B1_DESC', 'B1_UM', 'B1_DEPARTAMENTO', 'LOCALIZ', 'Cantidad', 'Costo', 'Importe', 'Iva', 'Totalreal')
        ->where('LOCALIZ', $LOCALIZ)
        ->get();

    // Crea el archivo Excel
    Excel::create('Anaqueles_Cotizacion', function($excel) use ($cotizacion) {
        $excel->sheet('hoja1', function($sheet) use ($cotizacion) {
            // Define nombres de columna personalizados
            $columnNames = ['CODIGO', 'DESCRIPCIÓN', 'UNIDAD', 'DEPARTAMENTO', 'LOCALIZ', 'CANTIDAD', 'COSTO', 'IMPORTE', 'IVA', 'TOTAL'];

            // Agrega los nombres de columna a la hoja de cálculo
            $sheet->appendRow($columnNames);

            // Agrega los datos desde la colección
            foreach ($cotizacion as $row) {
                $sheet->appendRow([
                    $row->B1_COD,
                    $row->B1_DESC,
                    $row->B1_UM,
                    $row->B1_DEPARTAMENTO,
                    $row->LOCALIZ,
                    $row->Cantidad,
                    $row->Costo,
                    $row->Importe,
                    $row->Iva,
                    $row->Totalreal,
                ]);
            }

            // Congela la primera fila
            $sheet->freezeFirstRow();
        });
    })->export('xlsx'); // Formato de exportación

    return redirect()->route('/'); // Redirige de nuevo a la vista
}

public function genexcel()
{
    // Recupera todos los registros de la tabla utilizando el modelo
    $resultados = Anaqueles8020Model::all();

    // Consulta la suma total de la columna totalvenanaquel
    $sumaTotal = Anaqueles8020Model::select(DB::raw('SUM(totalvenanaquel) as suma_totalvenanaquel'))
        ->first();

    // Pasa los resultados y la suma total a la vista
    return view('excel8020', ['resultados' => $resultados, 'sumaTotal' => $sumaTotal->suma_totalvenanaquel]);
}
//Crear controlador que muestre top (10) mas vendido en general
public function masvengen15($periodo)
{
    // Consultar la tabla y filtrar por PERIODO
    $productos = anaq_topmodel::where('PERIODO', $periodo)->get();
    
    // Retornar la vista con los resultados
    return view('topmasvendido15', ['resultados' => $productos]);
}

//Crear controlador que muestre top (10) mas vendido en general
public function masven6m($periodo)
{
    // Consultar la tabla y filtrar por PERIODO
    $productos = anaq_topmodel::where('PERIODO', $periodo)->get();
    
    // Retornar la vista con los resultados
    return view('masvengen6m', ['resultados' => $productos]);
}

public function masven1a($periodo)
{
    // Consultar la tabla y filtrar por PERIODO
    $productos = anaq_topmodel::where('PERIODO', $periodo)->get();
    
    // Retornar la vista con los resultados
    return view('masvengen1a', ['resultados' => $productos]);
}
public function masven3m($periodo)
{
    // Consultar la tabla y filtrar por PERIODO
    $productos = anaq_topmodel::where('PERIODO', $periodo)->get();
    
    // Retornar la vista con los resultados
    return view('masvengen3m', ['resultados' => $productos]);
}
  }