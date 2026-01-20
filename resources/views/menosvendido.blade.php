<!--public/resourses/views/menosvendido.blade.php: muestra top 5 productos menos vendidos del anaquel-->

@foreach ($resultados as $cotizacion)
@php
            $valor = $cotizacion->LOCALIZ;
        @endphp
        @endforeach
<!DOCTYPE html>
<html>
<head>
    <title>Productos Menos Vendidos</title>
    <link rel="stylesheet" href="/css/tablas.css">
</head>
<body>
    <button>
        <a href="#" data-ajax-url="{{ route('data', ['anaquel' => $valor]) }}" class="abrir-modal">Volver a Cotizacion</a>
    </button>
    <h1 align="center" >TOP 5 Productos Menos Vendidos de: @php echo $valor; @endphp</h1>
    <div id="tablacontainer">
    <table class="table">
        <thead>
            <tr class="menos">
                <th>Descripcion</th>
                <th>Total Vendido</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($resultados as $cotizacion)
                <tr>
                    <td>{{ $cotizacion->B1_DESC }}</td>
                    <td>${{ number_format($cotizacion->Totalreal,2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</body>
</html>
