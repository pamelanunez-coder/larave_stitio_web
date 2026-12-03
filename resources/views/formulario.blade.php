<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesion</title>
</head>
<body>
    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    <form action="{{ url('/formulario') }}" method="POST">
        @csrf
        usuario: <input type="text" name="usuario" placeholder="usuario" value="{{ old('usuario') }}">
        <br>
        password: <input type="password" name="password" placeholder="password">
        <br>
        ¿cuanto es {{ $n1 }}+{{ $n2 }}?=
        <input type="number" name="captcha" required>
        <br>
        <input type="submit" value="ingresar">
    </form>
</body>
</html>