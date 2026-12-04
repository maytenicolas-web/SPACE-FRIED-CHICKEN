<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ventas | Space Fried Chicken</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#F1E7E8; color:#38272A;">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Historial de ventas</h2>

        <a href="{{ route('ventas.crear') }}" class="btn btn-dark">
            + Nueva venta
        </a>
    </div>

    <a href="{{ route('vendedor.panel') }}" class="btn btn-secondary mb-3">
        Volver al panel
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Número</th>
                        <th>Vendedor</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Pago</th>
                        <th>Acción</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($ventas as $venta)
                        <tr>
                            <td>{{ $venta->numero_venta }}</td>
                            <td>{{ $venta->usuario->name }}</td>
                            <td>{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                            <td>Bs {{ number_format($venta->total, 2) }}</td>
                            <td>{{ $venta->metodo_pago }}</td>
                            <td>
                                <a href="{{ route('ventas.comprobante', $venta->id) }}"
                                   class="btn btn-sm btn-primary">
                                    Ver comprobante
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                Todavía no hay ventas registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>