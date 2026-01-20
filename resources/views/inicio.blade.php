<!--public/resourses/views/inicio.blade.php-->

<!-- Index principal que muestra mapa de autoservicio y accesos a reportes -->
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
    <link rel="icon" href="/img/megalogo.ico">
    </head>
    <body>

      <a href="/"><div class="contenedor-imagen">
        <img src="{{ URL::asset('img/megaservicio.png') }}" width="35%" height="auto"><br>
    </div></a>    
       <!--CONTENIDO DEL MODAL-->
    <div  class="modal fade" id="miModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
      <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
              <div class="modal-header">
                  <button  id="destruir-modal-btn" type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                      <span aria-hidden="true">&times;</span>
                  </button>
                 
              </div>
              <div class="modal-body"  class="modal-dialog modal-lg" role="document">
                  <!-- Contenido del modal, que podria ser cargado dinamicamente por AJAX -->
              </div>
              <div class="modal-footer">
                  <button id="destruir-modal-btn" type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
              </div>
          </div>
      </div>
  </div>
  <!-- Boton que alterna la leyenda de colores del esquema 80/20 -->
  <br><button type="button" class="btn btn-danger" id="toggleButton">Ver informacion de colores</button>
  <div class="tabla_explicacion">
      <img src="{{ URL::asset('img/tabla_explicacion.jpg') }}" width="42%" height="auto" id="imagenTablaExplicacion" style="display: none;">
  </div>
        <h1 align="center">ANAQUELES MEGA SERVICIO FERRETERO</h1>
        <H2 align="center">AUTOSERVICIO</H2>
        
<!-- Menu de mas vendidos en general --->

        <div class="dropdown-container">
    <div class="dropdown">
        <button id="dropdown-btn" class="dropdown-btn"><i class="fa-solid fa-gears"></i> Acciones extra</button>
        <ul id="dropdown-menu" class="dropdown-menu">
            <!-- Lista de accesos a vistas de ranking: cada opcion muestra un top de mas vendidos por periodo -->
        <li><a href="{{ route('masgeneral', ['periodo' => '15']) }}"><i class="fa-solid fa-calendar-days"></i> Ver los productos mas vendidos (15 DIAS) #1</a></li>
        <li><a href="{{ route('topmas3m', ['periodo' => '3M']) }}"><i class="fa-solid fa-calendar-days"></i>  Ver los productos mas vendidos (3 MESES) #3</a></li>
            <li><a href="{{ route('topmas6m', ['periodo' => '6M']) }}"><i class="fa-solid fa-calendar-days"></i></i>  Ver los productos mas vendidos (6 MESES) #2</a></li>
            <li><a href="{{ route('topmas1a', ['periodo' => '1A']) }}"><i class="fa-solid fa-calendar-days"></i>  Ver los productos mas vendidos (1 ANO) #3</a></li>
        </ul>
    </div>
</div>
   
    <!-- Mapa Contenido SVG e imagen de anaqueles -->  
    <!-- Mapa principal de autoservicio; cada poligono abre modal con cotizacion del anaquel -->
    <div class="justify-content-center">
        <div class="col-6 text-center" style="position: relative;">
          <img src="{{ URL::asset('img/autoservicio2.jpg') }}" alt="..." width="100%" height="auto">
          <svg width="100%" height="100%" viewBox="0 0 1080 1080" style="position: absolute; top: 0; left: 0;">
            @foreach ($datosAnaquel as $anaquel)
            <!-- Link que dispara modal y carga cotizacion via ruta 'data' segun anaquel seleccionado -->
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

           <!--Unico poligono perteneciente a Acabados para hacer referencia con el link; abre mapa especifico de acabados-->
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
<script src="/js/menu.js"></script>
@include('footer')
    </body>
</html>
