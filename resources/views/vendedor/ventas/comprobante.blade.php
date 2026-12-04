<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante de venta | Space Fried Chicken</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #F1E7E8;
            color: #38272A;
            font-family: Arial, sans-serif;
        }

        .comprobante {
            max-width: 700px;
            margin: 40px auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
        }

        .encabezado {
            text-align: center;
            border-bottom: 2px dashed #38272A;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .total {
            font-size: 24px;
            font-weight: bold;
            text-align: right;
        }

        @media print {
            .no-imprimir {
                display: none;
            }

            body {
                background: white;
            }

            .comprobante {
                box-shadow: none !important;
                margin: 0 auto;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="comprobante shadow">

        <div class="encabezado">
            <h2>SPACE FRIED CHICKEN</h2>
            <p class="mb-0">COMPROBANTE DE VENTA</p>
            <small>Gracias por su preferencia</small>
        </div>

        <div class="mb-4">
            <p><strong>Número:</strong> {{ $venta->numero_venta }}</p>
            <p><strong>Fecha:</strong> {{ $venta->created_at->format('d/m/Y H:i') }}</p>
            <p><strong>Vendedor:</strong> {{ $venta->usuario->name }}</p>
            <p><strong>Método de pago:</strong> {{ $venta->metodo_pago }}</p>
        </div>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach($venta->detalles as $detalle)
                    <tr>
                        <td>{{ $detalle->producto->nombre }}</td>
                        <td>{{ $detalle->cantidad }}</td>
                        <td>Bs {{ number_format($detalle->precio_unitario, 2) }}</td>
                        <td>Bs {{ number_format($detalle->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p class="total">
            TOTAL: Bs {{ number_format($venta->total, 2) }}
        </p>

        <div class="text-center mt-4">
            <p>¡Gracias por su compra!</p>
        </div>

        <div class="d-flex justify-content-center gap-2 no-imprimir">
            <button onclick="window.print()" class="btn btn-dark">
                Imprimir comprobante
            </button>

            <a href="{{ route('ventas.index') }}" class="btn btn-secondary">
                Volver a ventas
            </a>
        </div>

    </div>

</div>

</body>
</html>