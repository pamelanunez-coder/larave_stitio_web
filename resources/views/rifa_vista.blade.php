<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reserva Rifa</title>
</head>
<body>
    <h1>Reserva numeros para la rifa</h1>

    <form method="POST" action="{{ url('/rifa') }}">
        @csrf
        <label for="n_rifa"><strong>cantidad de numeros reservados:</strong></label>
        <input
            type="number"
            name="n_rifa"
            id="n_rifa"
            min="0"
            value="{{ old('n_rifa', $n_rifa) }}"
            required
        />
        <input type="submit" value="guardar"/>
    </form>

    <p><strong>Total a pagar:</strong> ${{ number_format($total ?? 0, 0, ',', '.') }}</p>

    <a href="{{ url('/panel') }}">Volver al panel</a>
</body>
</html>