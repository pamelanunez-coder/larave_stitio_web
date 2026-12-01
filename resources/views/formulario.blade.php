<html>
    <head>
        <title>Iniciar Sesion</title>
    </head>
    <body>
        <form action="/" method="POST">
            @csrf
            @if(!empty($error))
                <p>{{ $error }}</p>
            @endif
            usuario:<input type="text" name="usuario" placeholder="usuario" value="{{ $usuario ?? '' }}"/>
            password: <input type="password" name="password" placeholder="password"/>

            ¿cuanto es {{ $n1 . "+" . $n2 }}?=
            <input type="number" name="captcha" required>
            <input type="submit" value="ingresar">

        </form>

    </body>
</html>