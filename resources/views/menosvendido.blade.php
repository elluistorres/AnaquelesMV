@foreach ($resultados as $cotizacion)
@php
            $valor = $cotizacion->LOCALIZ;
        @endphp
        @endforeach

<!DOCTYPE html>
<html>
<head>
    <title>Productos Menos vendidos</title>
    <link rel="stylesheet" href="/css/tablas.css">
</head>
<body>
    <button>
        <a href="#" data-ajax-url="{{ route('data', ['anaquel' => $valor]) }}" class="abrir-modal">Volver a Cotización</a>
    </button>

    <h1 align="center" >TOP 5 Productos Menos Vendidos de: @php echo $valor; @endphp</h1>
    <table class="table" id="menos">
        <thead>
            <tr class="menos">
                <th>Descripción</th>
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
</body>
</html>
