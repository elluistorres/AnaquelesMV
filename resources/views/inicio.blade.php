<head>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    </head>
        

      <div class="justify-content-center">
        <div class="col-6 text-center" style="position: relative;">
          <img src="{{ URL::asset('img/anaqueles.jpg') }}" alt="..." width="100%" height="auto">
          <svg width="100%" height="100%" viewBox="0 0 1080 1080" style="position: absolute; top: 0; left: 0;">
            <!-- Aquí va el contenido del SVG, incluyendo el polygon y el text -->  
            @foreach ($datosAnaquel as $anaquel)
                <a href="{{ route('data', ['anaquel' => $anaquel->anaquel]) }}" data-toggle="modal" class="abrir-modal"> 
         <polygon
         id="{{ $anaquel->colorbase }}'"
         title="{{ $anaquel->anaquel }}"
         points="{{ $anaquel->points }}" /><text
         xml:space="preserve"
         style="font-size:9px;font-family:Arial;-inkscape-font-specification:Arial;fill:#ff0000"
         transform="{{ $anaquel->transform}}"><tspan
           sodipodi:role="line"
           x="{{ $anaquel->posx }}"
           y="{{ $anaquel->posy }}"
          >{{ $anaquel->anaquel }}</tspan></text></a>
          @endforeach
          </svg>
        </div>
      </div>
      @include('cotizacion')
    <script>
        $(document).ready(function() {
            $('.abrir-modal').click(function(e) {
                e.preventDefault();
                var mensaje = $('#miModal .modal-body').text(); // Obtiene el texto del modal
                $('#modalMensaje').text(mensaje);
                $('#miModal').modal('show');
            });
        });
    </script>
    