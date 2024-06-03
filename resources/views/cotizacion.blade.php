@foreach ($cotizaciones as $cotizacion)
@php
            $datourl = $cotizacion->LOCALIZ;
            $descripcion= $cotizacion->BE_DESCRIC;
        @endphp
        @endforeach
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <title>Datos anaqueles Megaservicio Ferretero</title>
    <link rel="stylesheet" href="/css/cotizacion.css">
  </head>
 <header>
            <h1 align="center">Anaquel Megaservicio Ferretero: @php echo $datourl; @endphp </h1>
            <h2 align="center"> @php echo $descripcion; @endphp </h2>
 </header>
 <body> 
    <div class="dropdown">
        <button id="dropdown-btn" class="dropdown-btn">Ver más acciones &#9660;</button>
        <ul id="dropdown-menu" class="dropdown-menu">
          <li><a href="#" data-ajax-url="{{ route('masvendido', ['LOCALIZ' => $datourl]) }}" class="abrir-modal"><i class="fa-solid fa-sack-dollar"></i> Ver los productos más vendidos #1</a></li>
          <li><a href="#" data-ajax-url="{{ route('menosvendido', ['LOCALIZ' => $datourl]) }}" class="abrir-modal"><i class="fa-solid fa-coins"></i>  Ver los productos menos vendidos #2</a></li>
          <li><a href="#" data-ajax-url="{{ route('totalvendido', ['LOCALIZ' => $datourl]) }}" class="abrir-modal"><i class="fa-solid fa-money-bills"></i>  Ver total vendido #3</a></li>
          <li><a href="{{ route('cotiexcel', ['LOCALIZ' => $datourl]) }}"><i class="fa-regular fa-file-excel"></i>  Descargar Anaquel #4</a></li>
          <li><a href="excel8020"><i class="fa-solid fa-clipboard-question"></i>  Ver Relación 80/20</a></li>
        </ul>
      </div>      
<div id="contenido-modal">

    <table id="move">
        <thead>
            <tr>
                <th>CÓDIGO</th>
                <th>DESCRIPCIÓN</th>
                <th>IMPORTE</th>
                <th>IVA</th>
                <th data-sort="float"><a href="#" style="text-decoration:none" COLOR="red">TOTAL</a></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($cotizaciones as $cotizacion)
                <tr>
                    <td>{{ $cotizacion->B1_COD }}</td>
                    <td>{{ $cotizacion->B1_DESC }}</td>
                    <td>${{ number_format($cotizacion->Importe,2) }}</td>
                    <td>${{ number_format($cotizacion->Iva,2) }}</td>
                    <td>${{ number_format($cotizacion->Totalreal,2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    <script src="/js/ordenprecio.js"></script>
    <script src="/js/menu.js"></script>
 </body>
</html>