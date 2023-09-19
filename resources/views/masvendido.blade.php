@foreach ($resultados as $cotizacion)
@php
            $valor = $cotizacion->LOCALIZ;
        @endphp
        @endforeach
<!DOCTYPE html>
<html>
<head>
    <title>Productos Más Vendidos</title>
    <link rel="stylesheet" href="/css/tablas.css">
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
    <button>
        <a href="#" data-ajax-url="{{ route('data', ['anaquel' => $valor]) }}" class="abrir-modal">Volver a Cotizacion</a>
    </button>
    <h1 align="center" >TOP 5 Productos Más Vendidos de: @php echo $valor; @endphp</h1>
    <div id="tablacontainer">
    <table class="table">
        <thead>
            <tr class="mas">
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
    </div>
         <!-- Script que controla el modal -->
<script>
    $(document).ready(function() {
        $('.abrir-modal').click(function(e) {
            e.preventDefault();

            // Cierra cualquier modal abierto
            $('.modal').modal('hide');

            // Obtiene la URL AJAX del atributo de datos
            var url = $(this).data('ajax-url');

            // Realiza una solicitud AJAX GET para obtener el contenido
            $.ajax({
                url: url,
                method: 'GET',
                success: function(response) {
                    // Inserta el contenido obtenido en el modal
                    $('#miModal .modal-body').html(response);
                    $('#miModal').modal('show');
                },
                error: function(error) {
                    console.log(error);
                }
            });
        });

        // Detecta cuando se cierra un modal y muestra otro si es necesario
        $('#miModal').on('hidden.bs.modal', function () {
            // Aquí puedes mostrar otro modal si es necesario después de que se cierre este
        });
    });
</script>
</body>
</html>
