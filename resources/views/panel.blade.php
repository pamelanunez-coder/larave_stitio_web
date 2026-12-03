<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagina principal</title>
</head>
<body>
    <h1>Pagina principal</h1>
    <p>Usuario conectado: <strong>{{ $usuario }}</strong></p>

    <div>
        <!-- Boton 1: Cerrar sesion (lleva a /cerrar_sesion, destruye sesion y muestra 'Volver login') -->
        <a href="{{ url('/cerrar_sesion') }}"><button type="button">Cerrar sesion</button></a>

        <!-- Boton 2: Buscador -->
        <a href="{{ url('/buscador') }}"><button type="button">Buscador</button></a>

       <!-- Boton 3: Rifa -->
        <a href="{{ url('/rifa') }}"><button type="button">Rifa</button></a>

        <!-- Boton 4 Subir Archivo -->
        <a href="{{ url('/subir_archivo') }}"><button type="button">Subir Archivo</button></a>

        <!-- Boton Archivos -->
        <a href="{{ url('/archivos') }}"><button type="button">Archivos</button></a>
    </div>
</body>
</html>