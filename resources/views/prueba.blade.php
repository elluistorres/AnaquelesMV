<!DOCTYPE html>
<html>
<head>
    <title>Prueba de Vista</title>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col">
                <h2>Datos de los Usuarios</h2>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <!-- Agrega aquí las demás columnas que quieras mostrar -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($usuarios as $usuario)
                            <tr>
                                <td>{{ $usuario->idUsuario }}</td>
                                <td>{{ $usuario->usuario }}</td>
                                <!-- Agrega aquí las demás columnas que quieras mostrar -->
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>

