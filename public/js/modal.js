//script Controla el modal
      $(document).on('click', '.abrir-modal', function(e) {
        // Script para eliminar fondos de modal adicionales
        $('#miModal').on('hidden.bs.modal', function() {
            $('.modal-backdrop').remove();
        });
    
        // Escuchar el evento 'hidden.bs.modal' del modal
        $('#miModal').on('hidden.bs.modal', function () {
            // Elimina el contenido del cuerpo del modal
            $('#miModal .modal-body').empty();
        });
    
        // Evento click en el botón "Destruir Modal"
        $('#destruir-modal-btn').click(function() {
            // Cierra el modal
            $('#miModal').modal('hide');
        });
    
        // Obtiene el modal actual
        var modal = $('#miModal');
    
        // Desvincula los eventos anteriores del modal
        modal.off('show.bs.modal');
    
        // Obtiene la URL AJAX del atributo de datos
        var url = $(this).data('ajax-url');
    
        // Realiza una solicitud AJAX GET para obtener el contenido
        $.ajax({
            url: url,
            method: 'GET',
            success: function(response) {
                // Verifica si la respuesta contiene el mensaje de alerta
                if (response.mensaje === 'Anaquel no dado de alta') {
                    modal.find('.modal-body').html('<p>' + response.mensaje + '</p>');
                } else {
                    // Inserta el contenido obtenido en el modal
                    modal.find('.modal-body').html(response);
                }
                modal.modal('show');
            },
            error: function(error) {
                console.log(error);
            }
        });
    });
    
//script de colores 
$(document).ready(function () {
    // Obtén todos los elementos con el atributo data-value
    $('[data-value]').each(function () {
        // Obtén el valor del atributo data-value
        var value = $(this).data('value');
        
        // Asigna el color de fondo según el valor
        switch (value) {
            case 'AA':
                $(this).css('fill', '#44FC12');
                break;
            case 'A':
                $(this).css('fill', '#12CBFC');
                break;
            case 'B':
                $(this).css('fill', '#E2FC08');
                break;
            case 'C':
                $(this).css('fill', '#FC0000');
                break;
            default:
                // Color predeterminado en caso de que el valor no coincida con ninguno de los anteriores
                $(this).css('fill', '#A4A1A4');
                break;
        }
    });
});


    // Abre y cierra la imagen
    const toggleButton = document.getElementById('toggleButton');
    const imagenTablaExplicacion = document.getElementById('imagenTablaExplicacion');

    // Variable para rastrear el estado de visibilidad de la imagen
    let imagenVisible = false;

    // Agregar un evento de clic al botón
    toggleButton.addEventListener('click', function () {
        // Alternar la visibilidad de la imagen al hacer clic
        if (imagenVisible) {
            imagenTablaExplicacion.style.display = 'none'; // Ocultar la imagen
        } else {
            imagenTablaExplicacion.style.display = 'block'; // Mostrar la imagen
        }
        imagenVisible = !imagenVisible; // Cambiar el estado de visibilidad
    });

  