<!--public/resourses/views/cotizacion.blade.php-->

@foreach ($cotizaciones as $cotizacion)
    @php
        $datourl = $cotizacion->LOCALIZ;
        $descripcion = $cotizacion->BE_DESCRIC;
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
    <h1 align="center">Anaquel Megaservicio Ferretero: {{ $datourl }}</h1>
    <h2 align="center">{{ $descripcion }}</h2>
</header>
<body>
    <div class="dropdown">
        <button id="dropdown-btn" class="dropdown-btn">Ver mas acciones &#9660;</button>
        <ul id="dropdown-menu" class="dropdown-menu">
            <!-- Opciones del modal: cargan vistas de top 5, total y exportacion del anaquel actual -->
            <li><a href="#" data-ajax-url="{{ route('masvendido', ['LOCALIZ' => $datourl]) }}" class="abrir-modal"><i class="fa-solid fa-sack-dollar"></i> Ver los productos mas vendidos #1</a></li>
            <li><a href="#" data-ajax-url="{{ route('menosvendido', ['LOCALIZ' => $datourl]) }}" class="abrir-modal"><i class="fa-solid fa-coins"></i> Ver los productos menos vendidos #2</a></li>
            <li><a href="#" data-ajax-url="{{ route('totalvendido', ['LOCALIZ' => $datourl]) }}" class="abrir-modal"><i class="fa-solid fa-money-bills"></i> Ver total vendido #3</a></li>
            <li><a href="{{ route('cotiexcel', ['LOCALIZ' => $datourl]) }}"><i class="fa-regular fa-file-excel"></i> Descargar Anaquel #4</a></li>
            <li><a href="excel8020"><i class="fa-solid fa-clipboard-question"></i> Ver Relacion 80/20</a></li>
        </ul>
    </div>

    <div id="contenido-modal">
        <table id="move">
            <thead>
                <tr>
                    <th>CODIGO</th>
                    <th>DESCRIPCION</th>
                    <th>PRECIO VENTA</th> <!-- Nuevo campo agregado -->
                    <th>IMPORTE</th>
                    <th>IVA</th>
                    <th data-sort="float"><a href="#" style="text-decoration:none" COLOR="red">TOTAL</a></th>
                    <th>INVENTARIO (F4)</th>
                </tr>
            </thead>
            <tbody>
    @foreach ($cotizaciones as $cotizacion)
        <tr>
            <td data-label="CODIGO">{{ $cotizacion->B1_COD }}</td>
            <td data-label="DESCRIPCION">{{ $cotizacion->B1_DESC }}</td>
            <td data-label="PRECIO VENTA">${{ number_format($cotizacion->DA1_PRCVEN, 2) }}</td>
            <td data-label="IMPORTE">${{ number_format($cotizacion->Importe, 2) }}</td>
            <td data-label="IVA">${{ number_format($cotizacion->Iva, 2) }}</td>
            <td data-label="TOTAL">${{ number_format($cotizacion->Totalreal, 2) }}</td>
            <td data-label="INVENTARIO (F4)">{{ number_format($cotizacion->B2_QATU, 0, '.', '') }}</td>
        </tr>
    @endforeach
</tbody>
        </table>
        <!-- Muestra la fecha de ultima actualizacion del anaquel si esta disponible -->
        @if(!empty($fecha_actualizacion))
        <p class="actualizacion">Ultima actualizacion: {{ $fecha_actualizacion }}</p>
    @endif
    </div>

    <script src="/js/ordenprecio.js"></script>
    <script src="/js/menu.js"></script>
</body>
</html>
