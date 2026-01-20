<?php
namespace App\Http\Controllers;
use App\anaquelesmodel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\anaquel8020;

// app/Http/Controllers/mapacontroller.php: controla vistas de mapa y tops por anaquel
class mapacontroller extends Controller
{
      /* ------------------MAPEO DE AUTOSERVICIO-------------------------*/
    // Muestra el mapa principal de autoservicio con poligonos SVG y datos 80/20 (ruta: /)
    public function mapa()
    {
        $datosAnaquel = anaquelesmodel::leftjoin('ANAQUELES8020', 'ANAQUELES8020.LOCALIZ', '=', 'ANAQMAP.anaquel')
        ->select('*')
        ->Wherein("ANAQMAP.anaquel",[
        'A1-24-B',
        'A1-24-C',
        'A1-24-D',
        'A1-25-B',
        'A1-25-C',
        'A2-26-A',
        'A2-26-B',
        'A1C-25-A',
        'A1C-25-D',
        'A3-29-B',
        'A3-29-A',
        'A2C-28-A',
        'A2-27-A',
        'A2-27-B',
        'A3-30-A',
        'A3-30-D',
        'A3-30-B',
        'A3C-30-C',
        'AC-40-C',
        'ACI-40-A',
        'ACI-40-B',
        'A3-31-A',
        'A3-31-B',
        'A3-31-C',
        'A3-31-D',
        'A3CE-31-E',
        'A3C-31-F',
        'A4-32-A',
        'A4-32-B',
        'A4-32-C',
        'A4-32-D',
        'A4-32-E',
        'A4-32-F',
        'A4C-32-G',
        'A4-33-B',
        'A4-33-C',
        'A4CI-33-D',
        'A4V-33-A',
        'A5-34-A',
        'A5-34-B',
        'A5-34-C',
        'A5C-34-D',
        'A5-35-B',
        'A5-35-D',
        'A5C-35-E',
        'A5C-35-F',
        'A5E-35-C',
        'ACC-39-A',
        'AC-39-B',
        'AC-39-C',
        'AM-37-A',
        'AM-37-B',
        'AM-37-C',
        'AMC-38-D',
        'AM-36-A',
        'AMV-36-B',
        'AMV-36-C',
        'AMV-36-D',
        'A5E-35-A',
        'A6-41-B',
        'A6-41-A',
        'A6-42-A',
        'A6-42-B',
        'A6-42-C',
        'A6-42-D',
        'A13-55-A',
        'A6-43-B',
        'A6-43-C',
        'A6C-43-A',
        'A6C-43-D',
        'A7-44-A',
        'A7-44-B',
        'A7-45-B',
        'A7-45-C',
        'A7C-45-A',
        'A7C-45-D',
        'A8-46-A',
        'A8-46-B',
        'A5C-47-D',
        'A8-47-B',
        'A8-47-C',
        'A8C-47-A',
        'A9-48-A',
        'A9-48-B',
        'A10-50-B',
        'A10-50-C',
        'A10C-50-A',
        'A10C-50-D',
        'A9-49-A',
        'A9-49-B',
        'A10-51-A',
        'A10-51-B',
        'A11-52-B',
        'A11-52-C',
        'A11C-52-A',
        'A11C-52-D',
        'A11-53-A',
        'A11-53-B',
        'A12-54-B',
        'A12-54-C',
        'A12C-54-A',
        'A12CV-54-D',
        'A13-55-A',
        'A13-55-F',
        'A13-55-G',
        'A13-55-H',
        'A13B-55-E',
        'A13E-55-C',
        'A13E-55-D',
        'A13-55-I',
        'A14-56-A',
        'A14-56-B',
        'A14C-56-C',
        'A15-57-A',
        'A15-57-B',
        'A15C-57-C',
        'A15-58-A',
        'A15-58-B',
        'A15C-58-C',
        'A16-59-A',
        'A16-59-B',
        'A16C-59-C',
        'A17C-61-A',
        'A16-60-A',
        'A16-60-B',
        'A16-60-C',
        'A17-61-B',
        'A17-61-C',
        'A17-61-D',
        'A17C-61-E',
        'A17-62-A',
        'A17-62-B',
        'A17-62-C',
        'A18-63-B',
        'A18-63-C',
        'A18-63-D',
        'A18C-63-A',
        'A18C-63-E',
        'A18-64-A',
        'A18-64-B',
        'A18-64-C',
        'A19-65-B',
        'A19-65-C',
        'A19-65-D',
        'A19C-65-A',
        'A19CE-65-E',
        'A19-66-B',
        'A19-66-C',
        'A19-66-D',
        'A19-66-E',
        'A19-66-F',
        'A19-66-G',
        'A19-66-H',
        'A19-66-I',
        'A19-66-J',
        'A20-67-A',
        'A20-67-B',
        'A20-67-C',
        'A20-67-D'])
        ->get();
        if ($datosAnaquel->isEmpty()) {
            // No se encontraron datos, mostrar alerta
            return view('inicio', ['alerta' => 'Anaquel no dado de alta']);
        }
    
        return view('inicio', ['datosAnaquel' => $datosAnaquel]);
    
    }

  /* ------------------MAPEO DE ACABADOS-------------------------*/
    // Muestra el mapa dedicado al departamento de acabados (ruta: /acabados)
    public function acabados()
    {
        $datosacabados = anaquelesmodel::leftjoin('ANAQUELES8020', 'ANAQUELES8020.LOCALIZ', '=', 'ANAQMAP.anaquel')
        ->select('*')
        ->Wherein("ANAQMAP.anaquel",[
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
'AAE-79-Ç',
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
     /* ------------------TOP MAS VENDIDOS-------------------------*/

/*----------mas vendidos---------------------*/
// Devuelve los 5 productos mas vendidos para un anaquel (ruta: /masvendido/{LOCALIZ})
public function masven($LOCALIZ)
{
    $resultados = DB::table('ANAQ.ANAQUELESMV')
        ->select('B1_DESC', 'Totalreal','LOCALIZ')
        ->where('LOCALIZ', $LOCALIZ)
        ->orderByDesc('Totalreal')
        ->take(5)
        ->get();

    return view('masvendido', ['resultados' => $resultados, 'LOCALIZ' => $LOCALIZ]);
}
/*----------menos vendidos---------------------*/
// Devuelve los 5 productos menos vendidos para un anaquel (ruta: /menosvendido/{LOCALIZ})
public function menos($LOCALIZ)
{
    $resultados = DB::table('ANAQ.ANAQUELESMV')
        ->select('B1_DESC', 'Totalreal', 'LOCALIZ')
        ->where('LOCALIZ', $LOCALIZ)
        ->orderBy('Totalreal', 'asc') // Correccion aquI
        ->take(5)
        ->get();

    return view('menosvendido', ['resultados' => $resultados, 'LOCALIZ' => $LOCALIZ]);
}

public function total($LOCALIZ)
{
    // Calcula el total vendido para uno o varios anaqueles (ruta: /totalvendido/{LOCALIZ})
    // Convierte la variable $LOCALIZ en un array (por ejemplo, si se envia como una lista separada por comas en la URL)
    $localizaciones = explode(',', $LOCALIZ);

    $resultados = DB::table('ANAQ.ANAQUELESMV')
        ->select('LOCALIZ', DB::raw('SUM(Totalreal) as totalvenanaquel'))
        ->whereIn('LOCALIZ', $localizaciones)
        ->groupBy('LOCALIZ')
        ->get();

    return view('totalvendido', ['resultados' => $resultados]);
}
}
 
