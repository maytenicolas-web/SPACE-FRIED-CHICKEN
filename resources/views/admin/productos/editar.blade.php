<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar producto | Space Fried Chicken</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #F1E7E8;
            font-family: Arial, sans-serif;
            color: #38272A;
        }

        .formulario {
            background: white;
            padding: 30px;
            border-radius: 12px;
            max-width: 650px;
            margin: 40px auto;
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

<div class="container">
    <div class="formulario">

        <h2 class="mb-4">Modificar producto</h2>
        <p>Actualiza los datos del producto seleccionado.</p>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('productos.actualizar', $producto->id) }}"
              method="POST" class="form-producto">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nombre del producto</label>
                <input type="text" name="nombre" class="form-control"
                       value="{{ old('nombre', $producto->nombre) }}"
                       maxlength="100" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control"
                          maxlength="500">{{ old('descripcion', $producto->descripcion) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Precio (Bs)</label>
                <input type="number" name="precio" class="form-control"
                       value="{{ old('precio', $producto->precio) }}"
                       min="0.01" max="999999.99"
                       step="0.01" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Disponibilidad</label>
                <select name="disponible" class="form-select" required>
                    <option value="1" {{ old('disponible', $producto->disponible) == '1' ? 'selected' : '' }}>
                        Disponible
                    </option>

                    <option value="0" {{ old('disponible', $producto->disponible) == '0' ? 'selected' : '' }}>
                        No disponible
                    </option>
                </select>
            </div>

            <button type="submit" class="btn btn-principal">
                Actualizar producto
            </button>

            <a href="{{ route('productos.index') }}" class="btn btn-secondary">
                Cancelar
            </a>

        </form>

    </div>
</div>

<script src="{{ asset('js/principal.js') }}"></script>

</body>
</html>