<!-- public/resourses/views/topmasvendido15.blade.php: top productos mas vendidos general 15 dias -->
<!DOCTYPE html>
<html lang="es">
<head>
<link rel="stylesheet" href="/css/cotizacion.css">
<link rel="stylesheet" href="/css/botonperiodos.css">
<link rel="stylesheet" href="/css/flechasorden.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados de la consulta</title>
</head>
<body>
<a href="/"><div class="contenedor-imagen">
        <img src="{{ URL::asset('img/megaservicio.png') }}" width="25%" height="auto"><br>
    </div></a>
    <!-- menu desplegable periodos de tiempo -->
<div class="wrap">
<span class="decor"></span>
<nav>
  <ul class="primary">
    <li>
      <a href="#">Cambiar periodo de tiempo</a>
      <ul class="sub">
        <li><a href="{{ route('topmas1a', ['periodo' => '1A']) }}">1 año</a></li>
        <li><a href="{{ route('topmas6m', ['periodo' => '6M']) }}">6 meses</a></li>
        <li><a href="{{ route('topmas3m', ['periodo' => '3M']) }}">3 meses</a></li>
        <li><a href="/">VOLVER A MAPA</a></li>
      </ul>
    </li>
  </ul>
</nav>
</div>
<!-- inicio de programa-->
    <h1 class="titulo">TOP productos mas vendidos en general periodo 15 dias</h1>

    <div id="contenido-modal">
    <table id="movetotal">
    <thead>
        <tr>
            <th>Código</th>
            <th>Descripción</th>
            <th id="veces">Veces</th>
            <th id="cantidad">Cantidad</th>
            <th id="total">Total</th>
            <th id="costo">Costo</th>
            <th id="utilidad">Utilidad</th>
            <th id="Porcentaje">Porcentaje</th>
           <!-- <th>periodo de tiempo</th>-->
        </tr>
    </thead>
        <tbody>
            @foreach($resultados as $producto)
                <tr>
                    <td>{{ $producto->CODIGO }}</td>
                    <td>{{ $producto->DESCRIPCION }}</td>
                    <td>{{ $producto->VECES }}</td>
                    <td>{{ intval($producto->CANTIDAD) }}</td>
                    <td>{{ number_format($producto->TOTALDINERO,2) }}</td>
                    <td>{{ number_format($producto->COSTO,2) }}</td>
                    <td>{{number_format($producto->TOTALUTILIDAD,6)}}</td>
                    <td>{{number_format($producto->PORCENTAJE,6)}}</td>
                    <!--<td>{{ $producto->PERIODO }}</td>-->
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    <script src="/js/menu.js"></script>
    <script src="/js/ordenartotales.js"></script>
</body>
</html>
