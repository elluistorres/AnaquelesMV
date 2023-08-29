<!DOCTYPE html>
<html>
<head>
    <title>Consulta de Cotizaciones</title>
    <link
      href="https://fonts.googleapis.com/css?family=Open+Sans+Condensed:300|Sonsie+One"
      rel="stylesheet"
      type="text/css"
    />
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>
    <h1 style="text-align:center">Listado de Cotizaciones</h1>

    <div class="container" id="tablacontainer">
  <div class="row">
    <div class="col">     
    <table class="table table-bordered border-primary table-primary">
        <thead>
            <tr class="bg-primary">
                <th>CODIGO</th>
                <th>DESCRIPCIÓN</th>
                <th>ANAQUEL</th>
                <th>IMPORTE1</th>
                <th>IMPORTE2</th>
                <th>TOTAL PARCIAL</th>
                <th>TOTAL REAL</th>
                <!-- Agrega más columnas según la estructura de tu tabla ANAQUELESMV -->
            </tr>
        </thead>
        <tbody>
            @foreach ($cotizaciones as $cotizacion)
                <tr>
                    <td>{{ $cotizacion->B1_COD }}</td>
                    <td>{{ $cotizacion->B1_DESC }}</td>
                    <td>{{ $cotizacion->LOCALIZ }}</td>
                    <td>{{ $cotizacion->Importe }}</td>
                    <td>{{ $cotizacion->Importe2 }}</td>
                    <td>{{ $cotizacion-> Total}}</td>
                    <td>{{ $cotizacion->Totalreal }}</td>
                    <!-- Agrega más celdas según la estructura de tu tabla ANAQUELESMV -->
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>
</div>
</body>
</html>
