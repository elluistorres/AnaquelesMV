<!DOCTYPE html>
<html>
<head>
    <title>Lista de Anaqueles</title>
</head>
<body>
    <h1>Lista de Anaqueles</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Anaqueles</th>
                <th>Color Base</th>
                <th>Points</th>
                <th>Transform</th>
                <th>PosX</th>
                <th>PosY</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mapa as $anaquel)
                <tr>
                    <td>{{ $anaquel->id }}</td>
                    <td>{{ $anaquel->anaquel }}</td>
                    <td>{{ $anaquel->colorbase }}</td>
                    <td>{{ $anaquel->points }}</td>
                    <td>{{ $anaquel->transform }}</td>
                    <td>{{ $anaquel->posx }}</td>
                    <td>{{ $anaquel->posy }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
