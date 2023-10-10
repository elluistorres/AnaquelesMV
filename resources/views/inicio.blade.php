<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />

    <title>Datos anaqueles Megaservicio Ferretero</title>
    <link rel="stylesheet" href="/css/app.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    </head>
    <body>
      <div class="contenedor-imagen">
        <img src="{{ URL::asset('img/megaservicio.png') }}" width="15%" height="auto">
    </div>    
       <!--CONTENIDO DEL MODAL-->
    <div  class="modal fade" id="miModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
      <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
              <div class="modal-header">
                  <button  id="destruir-modal-btn" type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                      <span aria-hidden="true">&times;</span>
                  </button>
                 
              </div>
              <div class="modal-body">
                  <!-- Contenido del modal, que podría ser cargado dinámicamente por AJAX -->
              </div>
              <div class="modal-footer">
                  <button id="destruir-modal-btn" type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
              </div>
          </div>
      </div>
  </div>
        <button type="button" class="btn btn-danger" id="toggleButton">
          Ver información de colores</button>
        <div class="tabla_explicacion">
            <img src="{{ URL::asset('img/tabla_explicacion.jpg') }}" width="42%" height="auto" id="imagenTablaExplicacion" style="display: none;">
        </div>
        <h1 align="center">ANAQUELES MEGASERVICIO FERRETERO</h1>
        <H2 align="center">AUTOSERVICIO</H2>
   
    <!-- Mapa Contenido SVG e imagen de anaqueles -->  
      <div class="justify-content-center">
        <div class="col-6 text-center" style="position: relative;">
          <img src="{{ URL::asset('img/autoservicio2.jpg') }}" alt="..." width="100%" height="auto">
          <svg width="100%" height="100%" viewBox="0 0 1080 1080" style="position: absolute; top: 0; left: 0;">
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

           <!--Unico poligono perteneciente a Acabados para hacer referencia con el link-->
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
<script src="/js/modal.js"></script>
@include('footer')
    </body>
</html>
