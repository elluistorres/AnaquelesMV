<!-- public/resourses/views/totalvendido.blade.php: muestra total vendido por anaquel o grupo -->

@foreach ($resultados as $cotizacion)
@php
            $valor = $cotizacion->LOCALIZ;
        @endphp
        @endforeach
<head>
    <title>Productos Mas Vendidos</title>
    <link rel="stylesheet" href="/css/tablas.css">
</head>
<!DOCTYPE html>
<html>
<head>
    <title>Total Vendido </title>
</head>
<body>
    <button>
        <a href="#" data-ajax-url="{{ route('data', ['anaquel' => $valor]) }}" class="abrir-modal">Volver a Cotizacion</a>
    </button>
    <h1 align="center">Total Vendido en Localizacion: @php echo $valor; @endphp</h1>

    <table class="table">
        <thead>
            <tr class="total">
                <th>Localizacion</th>
                <th>Total Vendido</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($resultados as $resultado)
                <tr>
                    <td>{{ $resultado->LOCALIZ }}</td>
                    <td>${{number_format($resultado->totalvenanaquel, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
