<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Excel;
use App\anaqueles8020model;


class Exportcontroller extends Controller
{
    public function exportar8020()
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
    
        return redirect()->route('/excel8020'); // Redirige de nuevo a la vista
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
  }