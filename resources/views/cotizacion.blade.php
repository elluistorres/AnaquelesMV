<head>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    </head>
    
<div class="modal fade" id="miModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Detalles de Cotización</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Tabla con los detalles de la cotización -->
                <table class="table table-bordered border-primary table-primary">
                    <thead>
                        <tr class="bg-primary">
                            <th>CÓDIGO</th>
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
                                <td>{{ $cotizacion->Total }}</td>
                                <td>{{ $cotizacion->Totalreal }}</td>
                                <!-- Agrega más celdas según la estructura de tu tabla ANAQUELESMV -->
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

