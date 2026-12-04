<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | Space Fried Chicken</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #F1E7E8;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
        }

        .login-box {
            background: white;
            width: 100%;
            max-width: 420px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.12);
        }

        h2 {
            color: #38272A;
            font-weight: bold;
        }

        .btn-login {
            background: #38272A;
            color: white;
            width: 100%;
            padding: 11px;
        }

        .btn-login:hover {
            background: #604449;
            color: white;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h2 class="text-center mb-2">SPACE FRIED CHICKEN</h2>
    <p class="text-center text-muted mb-4">Acceso al sistema</p>

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.ingresar') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Correo electrónico</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email') }}" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-login">
            Iniciar sesión
        </button>
    </form>

    <div class="text-center mt-3">
        <a href="{{ route('inicio') }}" class="text-muted">
            Volver al restaurante
        </a>
    </div>

</div>

</body>
</html>