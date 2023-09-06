@if(request()->has('anaquel'))
    @php
        $modelo = request('anaquel');
    @endphp

    <p>El anaquel es: {{$modelo->anaquel}}</p>
@else
    <p>Sin datos</p>
@endif

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


<h1>Dato para el Anaquel {{ $modelo->anaquel }}</h1>



<!-- Mostrar otros atributos del modelo si es necesario -->
</body>
</html>