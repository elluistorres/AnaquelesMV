<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Excel;
use App\anaqueles8020model;
use App\anaq_topmodel;

// app/Http/Controllers/Exportcontroller.php: manejo de exportes y vistas para reportes 80/20 y tops
class Exportcontroller extends Controller
{
    // Exporta la tabla 80/20 completa a Excel y redirige al PDF generado (ruta: /excel)
    public function exportar()
    {
        // Obtiene los datos de la tabla 80/20
        $data = anaqueles8020model::all();
    
        // Crea el archivo Excel
        Excel::create('anaqueles8020', function($excel) use ($data) {
            $excel->sheet('hoja1', function($sheet) use ($data) {
                // Definir nombres de columna personalizados
                $columnNames = ['ANAQUEL', 'TOTAL VENDIDO', 'PORCENTAJE','ACUMULADO','ABC ANAQUEL'];
                
                // Agrega los nombres de columna a la hoja de calculo
                $sheet->appendRow($columnNames);
    
                // Agrega los datos desde la coleccion
                foreach ($data as $row) {
                    $sheet->appendRow($row->toArray());
                }
    
                // Congela la primera fila
                $sheet->freezeFirstRow();
            });
        })->export('xlsx'); // Formato de exportacion
    
        return redirect()->route('/generapdf'); // Redirige de nuevo a la vista
    } 

    // Exporta a Excel la cotizacion detallada de un anaquel especifico (ruta: /cotiexcel/{LOCALIZ})
    public function exportarcotizacion($LOCALIZ)
    {
        // Obtiene los datos de la cotizacion con INNER JOIN y filtros adicionales
        $cotizacion = DB::table('ANAQ.ANAQUELESMV AS A')
            ->join('DA1010 AS B', 'B.DA1_CODPRO', '=', 'A.B1_COD') // Relacion con DA1010
            ->join('SB2010 AS C', 'C.B2_COD', '=', 'A.B1_COD') // Relacion con SB2010
            ->join('SB1010 AS D', 'D.B1_COD', '=', 'C.B2_COD') // Relacion con SB1010
            ->select(
                'A.B1_COD', 
                'A.B1_DESC', 
                'A.B1_UM', 
                'A.B1_DEPARTAMENTO', 
                'A.LOCALIZ', 
                'A.Cantidad', 
                'A.Costo', 
                'A.Importe', 
                'A.Iva', 
                'A.Totalreal',
                'B.DA1_PRCVEN', // Precio de venta
                'C.B2_QATU',    // Cantidad actual
                'D.B1_MSBLQL'   // Codigo de bloqueo
            )
            ->where('A.LOCALIZ', $LOCALIZ) // Filtra por localizacion
            ->where('B.DA1_CODTAB', 'L2') // Filtra por DA1_CODTAB = 'L2'
            ->where('D.B1_MSBLQL', '<>', '1') // Excluye productos bloqueados
            ->where('D.D_E_L_E_T_', '<>', '*') // Excluye productos eliminados
            ->where('C.B2_FILIAL', '05') // Filtra por filial '05'
            ->distinct() // Asegura que los datos sean unicos
            ->get();

        // Crea el archivo Excel
        Excel::create('Anaqueles_Cotizacion', function($excel) use ($cotizacion) {
            $excel->sheet('Reporte_Anaquel', function($sheet) use ($cotizacion) {
                // Define nombres de columna personalizados
                $columnNames = [
                    'CODIGO', 'DESCRIPCION', 'UNIDAD', 'DEPARTAMENTO', 'LOCALIZ', 
                    'CANTIDAD', 'COSTO', 'IMPORTE', 'IVA', 'TOTAL', 
                    'PRECIO_VENTA', 'INVENTARIO', 'BLOQUEADO'
                ];

                // Agrega los nombres de columna a la hoja de calculo
                $sheet->appendRow($columnNames);

                // Agrega los datos desde la coleccion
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
                        $row->DA1_PRCVEN, // Precio de venta
                        $row->B2_QATU,    // Cantidad actual en inventario
                        $row->B1_MSBLQL   // Estado de bloqueo
                    ]);
                }

                // Congela la primera fila
                $sheet->freezeFirstRow();
            });
        })->export('xlsx'); // Formato de exportacion

        return redirect()->route('/'); // Redirige de nuevo a la vista principal
    }

    // Renderiza la vista 80/20 con totales calculados (ruta: /excel8020)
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

    // Muestra el top mas vendido de 15 dias segun el periodo (ruta: /topmasvendidogen/{periodo})
    public function masvengen15($periodo)
    {
        // Consultar la tabla y filtrar por PERIODO
        $productos = anaq_topmodel::where('PERIODO', $periodo)->get();
        
        // Retornar la vista con los resultados
        return view('topmasvendido15', ['resultados' => $productos]);
    }

    // Muestra el top mas vendido de los ultimos 6 meses segun el periodo (ruta: /topmas6m/{periodo})
    public function masven6m($periodo)
    {
        // Consultar la tabla y filtrar por PERIODO
        $productos = anaq_topmodel::where('PERIODO', $periodo)->get();
        
        // Retornar la vista con los resultados
        return view('masvengen6m', ['resultados' => $productos]);
    }

    // Muestra el top mas vendido del ultimo ano segun el periodo (ruta: /topmas1a/{periodo})
    public function masven1a($periodo)
    {
        // Consultar la tabla y filtrar por PERIODO
        $productos = anaq_topmodel::where('PERIODO', $periodo)->get();
        
        // Retornar la vista con los resultados
        return view('masvengen1a', ['resultados' => $productos]);
    }

    // Muestra el top mas vendido de los ultimos 3 meses segun el periodo (ruta: /topmas3m/{periodo})
    public function masven3m($periodo)
    {
        // Consultar la tabla y filtrar por PERIODO
        $productos = anaq_topmodel::where('PERIODO', $periodo)->get();
        
        // Retornar la vista con los resultados
        return view('masvengen3m', ['resultados' => $productos]);
    }
}
