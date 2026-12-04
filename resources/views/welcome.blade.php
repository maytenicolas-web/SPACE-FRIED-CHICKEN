<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SPACE FRIED CHICKEN</title>

    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>

<body>

    <main class="bienvenida">

        <h2>BIENVENIDO A</h2>

        <h1>SPACE FRIED CHICKEN</h1>

        <p>El sabor que te encanta.</p>

        <a href="{{ route('inicio') }}" class="boton">
            ENTRAR
        </a>

    </main>

    <script src="{{ asset('js/principal.js') }}"></script>

</body>
</html>