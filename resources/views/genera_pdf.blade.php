<!DOCTYPE html>
<html lang="es">
<head>
    <style>
        .contenedor{
            width: 100%; /* Establece el ancho deseado del div contenedor, podría ser un porcentaje o un valor fijo */
    text-align: center; /* Alinea el contenido en el centro horizontal */
        }
        .tabla {
    width: 40%; /* Establece el ancho deseado para la tabla, ajusta según tus necesidades */
    margin: 0 auto; /* Centra la tabla horizontalmente en el div */
    font-family: sans-serif; /* Define la fuente de texto (opcional) */
    border: #000000 1px solid; /* Agrega un borde (opcional) */
    background-color:#ffffff; /* Agrega un fondo (opcional) */
}
        td {
  border: black 1px solid;
}
.contenedor-imagen img {
    margin-left: 25%; /* Ajusta el valor según la cantidad de desplazamiento deseada */
}

       
    </style>
</head>
<body>
    <div class="contenedor-imagen">
        <img src="{{ URL::asset('img/megaservicio.png') }}" width="15%" height="auto">
    </div>    
    <h1 align="center">ANAQUELES 80/20</h1>
    <div class="contenedor">
    <table class="tabla">
        <thead>
            <tr>
                <th>Anaquel</th>
                <th>Total vendido</th>
                <th>Porcentaje</th>
                <th>Acumulado</th>
                <th>ABC ANAQUEL</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($resultados as $resultado)
                <tr>
                    <td>{{ $resultado->LOCALIZ }}</td>
                    <td>${{ number_format( $resultado->totalvenanaquel,2) }}</td>
                    <td>{{ $resultado->porcentaje }}</td>
                    <td>{{ $resultado->acumulado }}</td>
                    <td>{{ $resultado->ABCANAQUEL }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p>Suma Total de todas la ventas de todos lo anaqueles: ${{ number_format($sumaTotal, 2) }}</p>
    </div>
</body>
</html>