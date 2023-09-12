@foreach ($datos as $dato)
    <!-- Mostrar los campos del modelo anaquelesmodel -->
    <p>ID: {{ $dato->anaquel }}</p>
    <p>color: {{ $dato->colorbase }}</p>
    <p>puntos: {{ $dato->points }}</p>
    <p>tranformacion: {{ $dato->transform }}</p>
    <p>posx: {{ $dato->posx }}</p>
    <p>posy: {{ $dato->posy }}</p>
    <!-- Agrega aquí los otros campos del modelo anaquelesmodel que desees mostrar -->

    <!-- Mostrar el campo ABCANAQUEL del modelo anaquel8020 -->
    <p>ABCANAQUEL: {{ $dato->ABCANAQUEL }}</p>
@endforeach