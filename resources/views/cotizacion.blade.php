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
<style>
    /*AJUSTE MENU DESPLEGABEL*/
.dropdown {
   position: relative;
    z-index: 2; /* Asegúrate de que el menú desplegable tenga un valor de z-index mayor */
 }
 
 .dropdown-btn {
   background-color: #f1f1f1;
   border: none;
   color: #333;
   padding: 10px 20px;
   cursor: pointer;
 }
 
 .dropdown-menu {
   display: none;
   position: absolute;
   background-color: #fff;
   min-width: 160px;
   box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
   z-index: 1;
 }
 
 .dropdown-menu li {
   padding: 12px 16px;
   text-decoration: none;
   display: block;
 }
 
 .dropdown-menu li:hover {
   background-color: #f1f1f1;
 }
 #menu{
    position: relative;
}
 #move th {
    position: sticky;
    top: 0;
    z-index: 1;
    background-color: cadetblue;
} /*fijamiento de encabezados de tablas*/
</style>

    <title>Datos anaqueles Megaservicio Ferretero</title>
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
          <li><a href="generapdf">Ver Relación 80/20</a></li>
        </ul>
      </div>      
<div id="contenido-modal">

    <table class="table table-responsive table-striped container" id="move">
        <thead>
            <tr class="bg-primary">
                <th>CÓDIGO</th>
                <th>DESCRIPCIÓN</th>
                <th>IMPORTE</th>
                <th>IVA</th>
                <th>TOTAL</th>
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
<script>
    //CONTROLADOR MENU DESPLEGABLE
    $(document).ready(function() {
  var dropdownBtn = $("#dropdown-btn");
  var dropdownMenu = $("#dropdown-menu");

  dropdownBtn.click(function() {
    dropdownMenu.toggle(); // Alternar la visibilidad del menú
  });

  // Cierra el menú si se hace clic fuera de él
  $(document).click(function(event) {
    if (!$(event.target).closest('.dropdown').length) {
      dropdownMenu.hide();
    }
  });
});
</script>
 </body>
</html>