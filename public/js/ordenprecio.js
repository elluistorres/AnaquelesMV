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
