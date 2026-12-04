<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes | Space Fried Chicken</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #F1E7E8; color: #38272A; font-family: Arial; }
        header { background: #38272A; color: white; padding: 22px; }
        .contenido { background: white; padding: 25px; border-radius: 12px; }
        .tarjeta { background: #F8F1F2; padding: 20px; border-radius: 10px; }
        .btn-principal { background: #38272A; color: white; }
        .btn-principal:hover { background: #604449; color: white; }
    </style>
</head>
<body>

<header>
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <h3>SPACE FRIED CHICKEN</h3>
            <p class="mb-0">Reportes de ventas</p>
        </div>
        <a href="{{ route('admin.panel') }}" class="btn btn-light">Volver al panel</a>
    </div>
</header>

<main class="container py-4">
    <div class="contenido">

        <h2>Reporte de ventas</h2>
        <p>Consulta los ingresos y las ventas registradas.</p>

        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label">Fecha inicial</label>
                <input type="date" name="fecha_inicio" class="form-control"
                    value="{{ $fechaInicio }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Fecha final</label>
                <input type="date" name="fecha_fin" class="form-control"
                    value="{{ $fechaFin }}">
            </div>

            <div class="col-md-4 d-flex align-items-end gap-2">
                <button class="btn btn-principal">Consultar</button>
                <a href="{{ route('reportes.index') }}" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="tarjeta">
                    <h5>Total de ventas</h5>
                    <h2>{{ $totalVentas }}</h2>
                </div>
            </div>

            <div class="col-md-6">
                <div class="tarjeta">
                    <h5>Ingresos totales</h5>
                    <h2>Bs {{ number_format($ingresos, 2) }}</h2>
                </div>
            </div>
        </div>

        <h4>Métodos de pago</h4>

        <div class="table-responsive mb-4">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Método</th>
                        <th>Monto recaudado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pagos as $pago)
                        <tr>
                            <td>{{ $pago->metodo_pago }}</td>
                            <td>Bs {{ number_format($pago->monto, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center">No hay pagos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <h4>Historial de ventas</h4>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Número</th>
                        <th>Vendedor</th>
                        <th>Fecha</th>
                        <th>Método</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ventas as $venta)
                        <tr>
                            <td>{{ $venta->numero_venta }}</td>
                            <td>{{ $venta->usuario?->name ?? 'No disponible' }}</td>
                            <td>{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $venta->metodo_pago }}</td>
                            <td>Bs {{ number_format($venta->total, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No hay ventas en este período.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</main>
</body>
</html>