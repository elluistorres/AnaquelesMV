@foreach ($cotizaciones as $cotizacion)
@php
            $datourl = $cotizacion->LOCALIZ;
        @endphp
        @endforeach
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />

    <title>Datos anaqueles Megaservicio Ferretero</title>
    <link
      href="https://fonts.googleapis.com/css?family=Open+Sans+Condensed:300|Sonsie+One"
      rel="stylesheet"
      type="text/css"
    />
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  </head>
 <header>
            <h1 align="center">Anaquel Megaservicio Ferretero</h1>
 </header>
 <div class="btn-group">
    <button type="button" class="dropdown-toggle"
            data-toggle="dropdown">
        Ver más acciones <span class="caret"></span>
    </button>

    <ul class="dropdown-menu" role="menu">
        <li><a href="#" data-ajax-url="{{ route('masvendido', ['LOCALIZ' => $datourl]) }}" class="abrir-modal">Ver los productos mas vendidos #1</a></li>
        <li><a href="#" data-ajax-url="{{ route('menosvendido', ['LOCALIZ' => $datourl]) }}" class="abrir-modal">Ver los productos menos vendidos #2</a></li>
        <li><a href="#" data-ajax-url="{{ route('totalvendido', ['LOCALIZ' => $datourl]) }}" class="abrir-modal">Ver total vendido #3</a></li>
        <li><a href="generapdf">Ver Relación 80/20</a></li>
    </ul>
</div>
 <body> 
    <table class="table">
        <thead>
            <tr class="bg-primary">
                <th>CÓDIGO</th>
                <th>DESCRIPCIÓN</th>
                <th>ANAQUEL</th>
                <th>IMPORTE1</th>
                <th>IMPORTE2</th>
                <th>TOTAL</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($cotizaciones as $cotizacion)
                <tr>
                    <td>{{ $cotizacion->B1_COD }}</td>
                    <td>{{ $cotizacion->B1_DESC }}</td>
                    <td>{{ $cotizacion->LOCALIZ }}</td>
                    <td>${{ number_format($cotizacion->Importe,2) }}</td>
                    <td>${{ number_format($cotizacion->Importe2,2) }}</td>
                    <td>${{ number_format($cotizacion->Totalreal,2) }}</td>
                </tr>
            @endforeach
            
        </tbody>
    </table>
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