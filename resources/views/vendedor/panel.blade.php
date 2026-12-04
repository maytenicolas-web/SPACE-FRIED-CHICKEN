
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Vendedor | Space Fried Chicken</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #F1E7E8;
            font-family: Arial, sans-serif;
            color: #38272A;
        }

        .encabezado {
            background: #38272A;
            color: white;
            padding: 25px;
        }

        .contenido {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .btn-principal {
            background: #38272A;
            color: white;
        }

        .btn-principal:hover {
            background: #604449;
            color: white;
        }
    </style>
</head>

<body>

<header class="encabezado">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <h3>SPACE FRIED CHICKEN</h3>
            <p class="mb-0">Panel de Ventas</p>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-light">Cerrar sesión</button>
        </form>
    </div>
</header>

<main class="container py-5">

    <div class="contenido">

        <h2>Bienvenido, {{ auth()->user()->name }}</h2>

        <p>Desde aquí podrás registrar las ventas presenciales del restaurante.</p>

        <hr>

        <h4>Gestión de ventas</h4>

        <p>Selecciona una de las siguientes opciones:</p>

        <div class="d-flex flex-wrap gap-3 mt-4">

            <a href="{{ route('ventas.crear') }}" class="btn btn-principal btn-lg">
                Registrar nueva venta
            </a>

            <a href="{{ route('ventas.index') }}" class="btn btn-outline-dark btn-lg">
                Historial de ventas
            </a>

        </div>

    </div>

</main>

</body>
</html>
