@foreach ($resultados as $cotizacion)
@php
            $valor = $cotizacion->LOCALIZ;
        @endphp
        @endforeach
<head>
    <title>Productos Más Vendidos</title>
    <link
    href="https://fonts.googleapis.com/css?family=Open+Sans+Condensed:300|Sonsie+One"
    rel="stylesheet"
    type="text/css"
  />
   <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>

<!DOCTYPE html>
<html>
<head>
    <title>Total Vendido </title>
</head>
<body>
    <h1 align="center">Total Vendido en Localización</h1>

    <table class="table">
        <thead>
            <tr class="bg-primary">
                <th>Localización</th>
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
