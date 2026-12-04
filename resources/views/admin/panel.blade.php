<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración | Space Fried Chicken</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #F1E7E8;
            font-family: Arial, sans-serif;
            color: #38272A;
        }

        .contenedor {
            max-width: 1000px;
            margin: 50px auto;
        }

        .tarjeta {
            background: white;
            padding: 25px;
            border-radius: 12px;
            height: 100%;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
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

<div class="container contenedor">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>SPACE FRIED CHICKEN</h2>
            <p>Panel de Administración</p>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger">Cerrar sesión</button>
        </form>
    </div>

    <div class="mb-4">
        <h3>Bienvenido, {{ auth()->user()->name }}</h3>
        <p>Desde aquí puedes administrar el sistema del restaurante.</p>
    </div>

    <div class="row g-4">

        <!-- PRODUCTOS -->
        <div class="col-md-4">
            <div class="tarjeta">
                <h4>Productos</h4>
                <p>Registrar, modificar, eliminar y consultar productos.</p>

                <a href="{{ route('productos.index') }}" class="btn btn-principal">
                    Administrar productos
                </a>
            </div>
        </div>

        <!-- USUARIOS -->
        <div class="col-md-4">
            <div class="tarjeta">
                <h4>Usuarios</h4>
                <p>Registrar, modificar, eliminar y consultar usuarios.</p>

                <a href="{{ route('usuarios.index') }}" class="btn btn-principal">
                    Administrar usuarios
                </a>
            </div>
        </div>

        <!-- REPORTES -->
        <div class="col-md-4">
            <div class="tarjeta">
                <h4>Reportes</h4>
                <p>Consultar ventas, ingresos y métodos de pago.</p>

                <a href="{{ route('reportes.index') }}" class="btn btn-principal">
                    Ver reportes
                </a>
            </div>
        </div>

    </div>

</div>

</body>
</html>