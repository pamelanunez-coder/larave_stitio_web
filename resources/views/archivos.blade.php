<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de comprobante</title>
</head>
<body>
    @if(count($archivos) > 0)
        <p>listado de comprobante</p>
        <ul>
            @foreach($archivos as $archivo)
                <li>
                    <a href="{{ $archivo['url'] }}" target="_blank">{{ $archivo['nombre'] }}</a>
                </li>
            @endforeach
        </ul>
    @else
        <p>No hay comprobantes subidos.</p>
    @endif

    <hr>
    <a href="{{ url('/panel') }}">Volver al panel</a>
</body>
</html>