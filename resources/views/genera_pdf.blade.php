<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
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
th{
    text-align: center;
}  
    </style>
</head>
<body>
    <div class="text-center">   
    <form action="{{ route('Excel') }}" method="get">
        <button type="submit" class="btn btn-success">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-filetype-xlsx" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M14 4.5V11h-1V4.5h-2A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v9H2V2a2 2 0 0 1 2-2h5.5L14 4.5ZM7.86 14.841a1.13 1.13 0 0 0 .401.823c.13.108.29.192.479.252.19.061.411.091.665.091.338 0 .624-.053.858-.158.237-.105.416-.252.54-.44a1.17 1.17 0 0 0 .187-.656c0-.224-.045-.41-.135-.56a1.002 1.002 0 0 0-.375-.357 2.028 2.028 0 0 0-.565-.21l-.621-.144a.97.97 0 0 1-.405-.176.37.37 0 0 1-.143-.299c0-.156.061-.284.184-.384.125-.101.296-.152.513-.152.143 0 .266.023.37.068a.624.624 0 0 1 .245.181.56.56 0 0 1 .12.258h.75a1.093 1.093 0 0 0-.199-.566 1.21 1.21 0 0 0-.5-.41 1.813 1.813 0 0 0-.78-.152c-.293 0-.552.05-.777.15-.224.099-.4.24-.527.421-.127.182-.19.395-.19.639 0 .201.04.376.123.524.082.149.199.27.351.367.153.095.332.167.54.213l.618.144c.207.049.36.113.462.193a.387.387 0 0 1 .153.326.512.512 0 0 1-.085.29.558.558 0 0 1-.255.193c-.111.047-.25.07-.413.07-.117 0-.224-.013-.32-.04a.837.837 0 0 1-.249-.115.578.578 0 0 1-.255-.384h-.764Zm-3.726-2.909h.893l-1.274 2.007 1.254 1.992h-.908l-.85-1.415h-.035l-.853 1.415H1.5l1.24-2.016-1.228-1.983h.931l.832 1.438h.036l.823-1.438Zm1.923 3.325h1.697v.674H5.266v-3.999h.791v3.325Zm7.636-3.325h.893l-1.274 2.007 1.254 1.992h-.908l-.85-1.415h-.035l-.853 1.415h-.861l1.24-2.016-1.228-1.983h.931l.832 1.438h.036l.823-1.438Z"/>
              </svg>
            Exportar a Excel</button>
    </form>
    </div><br>
   
    <div class="text-center">
        <a href="/">
            <button type="button" class="btn btn-danger">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-return-left" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M14.5 1.5a.5.5 0 0 1 .5.5v4.8a2.5 2.5 0 0 1-2.5 2.5H2.707l3.347 3.346a.5.5 0 0 1-.708.708l-4.2-4.2a.5.5 0 0 1 0-.708l4-4a.5.5 0 1 1 .708.708L2.707 8.3H12.5A1.5 1.5 0 0 0 14 6.8V2a.5.5 0 0 1 .5-.5z"></path>
                </svg>
                VOLVER AUTOSERVICIO
            </button>
        </a>
    </div>
    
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
    @include('footer')
</body>
</html>