<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos | Space Fried Chicken</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #F1E7E8;
            font-family: Arial, sans-serif;
            color: #38272A;
        }

        .contenedor {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-top: 35px;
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
        <h2>Gestión de productos</h2>

        <a href="{{ route('productos.crear') }}" class="btn btn-principal">
            + Registrar producto
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Producto</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Disponibilidad</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($productos as $producto)
                    <tr>
                        <td>{{ $producto->id }}</td>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ $producto->descripcion ?? 'Sin descripción' }}</td>
                        <td>Bs {{ number_format($producto->precio, 2) }}</td>

                        <td>
                            @if($producto->disponible)
                                <span class="badge bg-success">Disponible</span>
                            @else
                                <span class="badge bg-danger">No disponible</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('productos.editar', $producto->id) }}"
                               class="btn btn-warning btn-sm">
                                Editar
                            </a>

                            <form action="{{ route('productos.eliminar', $producto->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Seguro que deseas eliminar este producto?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            No hay productos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <a href="{{ route('admin.panel') }}" class="btn btn-secondary">
        Volver al panel
    </a>

</div>

</body>
</html>