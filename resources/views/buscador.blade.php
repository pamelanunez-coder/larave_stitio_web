<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Buscador</title>
</head>
<body>
    <h1>Buscador de participantes</h1>

    @if(!is_null($mensaje))
        <p><strong>{{ $mensaje }}</strong></p>
    @endif

    <form method="GET" action="{{ url('/buscador') }}">
        <label for="grupo_alfa">grupo_alfa:</label>
        <input type="text" name="grupo_alfa" id="grupo_alfa" value="{{ $grupo_alfa }}" placeholder="Ej: Grupo A">
        <br>

        <label for="nombre">nombre:</label>
        <input type="text" name="nombre" id="nombre" value="{{ $nombre }}" placeholder="Ej: Daniel">
        <br>

        <label for="apellido">apellido:</label>
        <input type="text" name="apellido" id="apellido" value="{{ $apellido }}" placeholder="Ej: Riquelme">
        <br>

        <label for="ciudad">ciudad:</label>
        <input type="text" name="ciudad" id="ciudad" value="{{ $ciudad }}" placeholder="Ej: Valparaiso">
        <br>

        <button type="submit">Buscar</button>
    </form>

    <br>
    <a href="{{ url('/panel') }}">Volver al panel</a>
</body>
</html>