<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />

    <title>Datos anaqueles Megaservicio Ferretero</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="/css/app.css">
    </head>
    <body>
        
        <div class="tabla_explicacion">
            <img src="{{ URL::asset('img/tabla_explicacion.jpg') }}" width="42%" height="auto">
        </div>

        <h1 align="center">ANAQUELES MEGASERVICIO FERRETERO</h1>
        <H2 align="center">AUTOSERVICIO</H2>

    <div  class="modal fade" id="miModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                   
                </div>
                <div class="modal-body">
                    <!-- Contenido del modal, que podría ser cargado dinámicamente por AJAX -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
   
    
      <div class="justify-content-center">
        <div class="col-6 text-center" style="position: relative;">
          <img src="{{ URL::asset('img/anaqueles.jpg') }}" alt="..." width="100%" height="auto">
          <svg width="100%" height="100%" viewBox="0 0 1080 1080" style="position: absolute; top: 0; left: 0;">
            <!-- Aquí va el contenido del SVG, incluyendo el polygon y el text -->  
            @foreach ($datosAnaquel as $anaquel)
            <a href="#" data-toggle="modal" data-target="#miModal" data-ajax-url="{{ route('data', ['anaquel' => $anaquel->anaquel]) }}" class="abrir-modal">
         <polygon
         class="item" id="{{ $anaquel->ABCANAQUEL }}" data-value="{{ $anaquel->ABCANAQUEL }}"
         title="{{ $anaquel->anaquel }}"
         points="{{ $anaquel->points }}" /><text
         xml:space="preserve"
         style="font-size:9px;font-family:Arial;-inkscape-font-specification:Arial;fill:#000000"
         transform="{{ $anaquel->transform}}"><tspan
           sodipodi:role="line"
           x="{{ $anaquel->posx }}"
           y="{{ $anaquel->posy }}"
          >{{ $anaquel->anaquel }}</tspan></text></a>
          @endforeach
          <a href="acabados">
          <polygon
          id="acabados"
          points="869,537,984,537,984,576,869,576" /><text
          style="font-size:10.6667px;font-family:Arial;-inkscape-font-specification:Arial;fill:#000000">
          <tspan
            x="896.86487"
            y="559.29559">ACABADOS</tspan></text></a>
          </svg>
        </div>
      </div>
     
     
    <script>
       $(document).ready(function() {
    $('.abrir-modal').click(function(e) {
        e.preventDefault();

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
});
    </script>
<script>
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
                    $(this).css('fill', '#CCCCCC');
                    break;
            }
        });
    });
</script>
    </body>
</html>
