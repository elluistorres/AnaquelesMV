<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\anaquelesmodel;
use App\of_usuario;
use App\anaqueles8020model;
use Illuminate\Support\Facades\DB;

// app/Http/Controllers/TestController.php: controla vistas de cotizacion y reportes PDF
class TestController extends Controller
{
    // Devuelve la vista de cotizacion para un anaquel con datos de inventario y fecha de actualizacion (ruta: /cotizacion/{anaquel})
    public function mostrarCotizacion($anaquel)
    {
        $cotizaciones = DB::table('ANAQ.ANAQUELESMV AS A')
            ->join('SBE010 AS S', 'S.BE_LOCALIZ', '=', 'A.LOCALIZ') // Join con SBE010
            ->join('DA1010 AS B', 'B.DA1_CODPRO', '=', 'A.B1_COD') // Join con DA1010
            ->join('SB2010 AS C', 'C.B2_COD', '=', 'A.B1_COD') // Relacion con SB2010
            ->join('SB1010 AS D', 'D.B1_COD', '=', 'C.B2_COD') // Relacion con SB1010
            ->select('A.*', 'S.*', 'B.DA1_PRCVEN', 'C.B2_QATU','D.B1_MSBLQL')
            ->where('A.LOCALIZ', $anaquel)
            ->where('B.DA1_CODTAB', 'L2') // Filtra por DA1_CODTAB = 'L2'
            ->where('D.B1_MSBLQL', '<>', '1') // Excluye productos bloqueados
            ->where('D.D_E_L_E_T_', '<>', '*') // Excluye productos eliminados
            ->where('C.B2_FILIAL', '05') // Filtra por filial '05'
            ->distinct() // Asegura que los datos sean unicos
            ->get(); // Obtiene los resultados
        // Obtener SOLO la FECHA de LOG_OFUBICA (si existe)
        $fechaActualizacion = DB::table('LOG_OFUBICA')
            ->where('LOCALIZ', $anaquel)
            ->orderBy('FECHA', 'desc')
            ->pluck('FECHA')
            ->first();
        
        if ($fechaActualizacion === null) {
            $fechaActualizacion = 'sin actualizar';
        }
        
        // Si no hay datos para el anaquel, responde mensaje para el modal
        if ($cotizaciones->isEmpty()) {
            return response()->json(['mensaje' => 'El anaquel no ha sido llenado']);
        }

        return view('cotizacion', [
            'cotizaciones' => $cotizaciones,
            'fecha_actualizacion' => $fechaActualizacion // Enviamos solo la fecha
        ]);

        return view('cotizacion', ['cotizaciones' => $cotizaciones]);
    }

    // Genera la vista de PDF con datos 80/20 (ruta: /generapdf)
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
