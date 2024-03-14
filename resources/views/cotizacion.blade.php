@foreach ($cotizaciones as $cotizacion)
@php
            $datourl = $cotizacion->LOCALIZ;
            $descripcion= $cotizacion->BE_DESCRIC;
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
            <h1 align="center">Anaquel Megaservicio Ferretero: @php echo $datourl; @endphp </h1>
            <h2 align="center"> @php echo $descripcion; @endphp </h2>
 </header>
 <body> 
    <div class="dropdown">
        <button id="dropdown-btn" class="dropdown-btn">Ver más acciones &#9660;</button>
        <ul id="dropdown-menu" class="dropdown-menu">
          <li><a href="#" data-ajax-url="{{ route('masvendido', ['LOCALIZ' => $datourl]) }}" class="abrir-modal">Ver los productos más vendidos #1</a></li>
          <li><a href="#" data-ajax-url="{{ route('menosvendido', ['LOCALIZ' => $datourl]) }}" class="abrir-modal">Ver los productos menos vendidos #2</a></li>
          <li><a href="#" data-ajax-url="{{ route('totalvendido', ['LOCALIZ' => $datourl]) }}" class="abrir-modal">Ver total vendido #3</a></li>
          <li><a href="{{ route('cotiexcel', ['LOCALIZ' => $datourl]) }}">Descargar Anaquel #4</a></li>
          <li><a href="excel8020">Ver Relación 80/20</a></li>
        </ul>
      </div>      
<div id="contenido-modal">

    <table class="table table-responsive table-striped container" id="move">
        <thead>
            <tr>
                <th>CÓDIGO</th>
                <th>DESCRIPCIÓN</th>
                <th>IMPORTE</th>
                <th>IVA</th>
                <th data-sort="float"><a href="#" style="text-decoration:none" COLOR="red">TOTAL</a></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($cotizaciones as $cotizacion)
                <tr>
                    <td>{{ $cotizacion->B1_COD }}</td>
                    <td>{{ $cotizacion->B1_DESC }}</td>
                    <td>${{ number_format($cotizacion->Importe,2) }}</td>
                    <td>${{ number_format($cotizacion->Iva,2) }}</td>
                    <td>${{ number_format($cotizacion->Totalreal,2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    <script src="/js/menu.js"></script>
    <script>
        $(document).ready(function() {
            // Agrega un atributo "data-sort" a la columna "TOTAL" en la cabecera
            $('#move thead th:nth-child(5)').attr('data-sort', 'float');
        
            // Agrega un manejador de clic al encabezado de la columna "TOTAL"
            $('#move thead th:nth-child(5)').on('click', function() {
                sortTable($('#move'), 4, $(this).attr('data-sort'));
            });
        
            // Función para ordenar la tabla
            function sortTable(table, columnIndex, dataType) {
                var rows = table.find('tbody tr').get();
        
                rows.sort(function(a, b) {
                    var aValue = $(a).find('td').eq(columnIndex).text();
                    var bValue = $(b).find('td').eq(columnIndex).text();
        
                    // Parsea los valores como números si el tipo de datos es 'float'
                    if (dataType === 'float') {
                        aValue = parseFloat(aValue.replace(/[^0-9.-]+/g, ''));
                        bValue = parseFloat(bValue.replace(/[^0-9.-]+/g, ''));
                    }
        
                    return aValue - bValue;
                });
        
                // Invierte el orden si ya está ordenado ascendentemente
                if (table.hasClass('asc')) {
                    rows.reverse();
                    table.removeClass('asc');
                } else {
                    table.addClass('asc');
                }
        
                $.each(rows, function(index, row) {
                    table.children('tbody').append(row);
                });
            }
        });
        </script>
 </body>
</html>