<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Subir Archivo</title>
</head>
<body>
    @if(!empty($mensaje))
        <p><strong>{{ $mensaje }}</strong></p>
    @endif

    <form method="POST" action="{{ url('/subir_archivo') }}" enctype="multipart/form-data">
        @csrf
        <label for="comprobante">Sube tu comprobante</label>
        <input type="file" name="comprobante" id="comprobante" required>
        <br>
        <button type="submit">Subir Archivo</button>
    </form>

    @if(!empty($ultimo_comprobante))
        <p>Ultimo comprobante: <a href="{{ asset($ultimo_comprobante) }}" target="_blank">{{ $ultimo_comprobante }}</a></p>
    @endif

    <br>
    <a href="{{ url('/panel') }}">Volver al panel</a>
</body>
</html>