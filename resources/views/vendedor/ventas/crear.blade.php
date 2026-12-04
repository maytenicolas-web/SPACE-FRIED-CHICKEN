
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva venta | Space Fried Chicken</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #F1E7E8; color: #38272A; font-family: Arial, sans-serif; }
        .contenedor { max-width: 850px; margin: 40px auto; }
        .tarjeta { background: white; padding: 30px; border-radius: 12px; }
    </style>
</head>
<body>

<div class="container contenedor">
    <div class="tarjeta shadow-sm">
        <h2 class="mb-4">Registrar nueva venta</h2>

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <p class="mb-0">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div id="mensaje-api" class="alert alert-info">
            Cargando productos...
        </div>

        <form action="{{ route('ventas.guardar') }}" method="POST">
            @csrf

            <div id="productos"></div>

            <button type="button" id="agregar" class="btn btn-secondary mb-4" disabled>
                + Agregar otro producto
            </button>

            <div class="mb-3">
                <label class="form-label">Método de pago</label>
                <select name="metodo_pago" class="form-select" required>
                    <option value="">Seleccionar método</option>
                    <option value="Efectivo">Efectivo</option>
                    <option value="QR">QR</option>
                </select>
            </div>

            <div class="alert alert-info">
                <h4 class="mb-0">Total aproximado: Bs <span id="total">0.00</span></h4>
                <small>El total definitivo será calculado por el servidor.</small>
            </div>

            <button type="submit" class="btn btn-success">Registrar venta</button>
            <a href="{{ route('vendedor.panel') }}" class="btn btn-secondary">Volver</a>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const contenedor = document.getElementById('productos');
    const total = document.getElementById('total');
    const agregar = document.getElementById('agregar');
    const mensaje = document.getElementById('mensaje-api');

    let productosDisponibles = [];
    let contador = 0;

    function crearFila() {
        const fila = document.createElement('div');
        fila.className = 'fila-producto row g-2 mb-3';

        const columnaProducto = document.createElement('div');
        columnaProducto.className = 'col-md-7';

        const etiqueta = document.createElement('label');
        etiqueta.className = 'form-label';
        etiqueta.textContent = 'Producto';

        const select = document.createElement('select');
        select.name = `productos[${contador}][producto_id]`;
        select.className = 'form-select producto';
        select.required = true;

        const inicial = document.createElement('option');
        inicial.value = '';
        inicial.textContent = 'Seleccionar producto';
        select.appendChild(inicial);

        productosDisponibles.forEach(producto => {
            const opcion = document.createElement('option');
            opcion.value = producto.id;
            opcion.textContent = `${producto.nombre} - Bs ${Number(producto.precio).toFixed(2)}`;
            opcion.dataset.precio = producto.precio;
            select.appendChild(opcion);
        });

        columnaProducto.append(etiqueta, select);

        const columnaCantidad = document.createElement('div');
        columnaCantidad.className = 'col-md-3';

        const etiquetaCantidad = document.createElement('label');
        etiquetaCantidad.className = 'form-label';
        etiquetaCantidad.textContent = 'Cantidad';

        const cantidad = document.createElement('input');
        cantidad.type = 'number';
        cantidad.name = `productos[${contador}][cantidad]`;
        cantidad.className = 'form-control cantidad';
        cantidad.min = '1';
        cantidad.max = '1000';
        cantidad.value = '1';
        cantidad.required = true;

        columnaCantidad.append(etiquetaCantidad, cantidad);

        const columnaEliminar = document.createElement('div');
        columnaEliminar.className = 'col-md-2 d-flex align-items-end';

        const boton = document.createElement('button');
        boton.type = 'button';
        boton.className = 'btn btn-danger eliminar';
        boton.textContent = 'Quitar';

        columnaEliminar.appendChild(boton);
        fila.append(columnaProducto, columnaCantidad, columnaEliminar);

        contenedor.appendChild(fila);
        contador++;
    }

    function calcularTotal() {
        let suma = 0;

        document.querySelectorAll('.fila-producto').forEach(fila => {
            const opcion = fila.querySelector('.producto').selectedOptions[0];
            const precio = Number(opcion?.dataset.precio || 0);
            const cantidad = Number(fila.querySelector('.cantidad').value || 0);

            suma += precio * cantidad;
        });

        total.textContent = suma.toFixed(2);
    }

    async function cargarProductos() {
        try {
            const respuesta = await fetch('/api/productos');

            if (!respuesta.ok) {
                throw new Error('No se pudieron cargar los productos.');
            }

            const datos = await respuesta.json();

            productosDisponibles = datos.filter(
                producto => Number(producto.disponible) === 1
            );

            if (productosDisponibles.length === 0) {
                mensaje.textContent = 'No hay productos disponibles.';
                mensaje.className = 'alert alert-warning';
                return;
            }

            mensaje.remove();
            crearFila();
            agregar.disabled = false;

        } catch (error) {
            mensaje.textContent = 'Error al cargar productos. Actualiza la página.';
            mensaje.className = 'alert alert-danger';
            console.error(error);
        }
    }

    agregar.addEventListener('click', crearFila);

    contenedor.addEventListener('input', calcularTotal);
    contenedor.addEventListener('change', calcularTotal);

    contenedor.addEventListener('click', function (e) {
        if (e.target.classList.contains('eliminar')) {
            if (document.querySelectorAll('.fila-producto').length > 1) {
                e.target.closest('.fila-producto').remove();
                calcularTotal();
            }
        }
    });

    cargarProductos();
});
</script>

</body>
</html>
