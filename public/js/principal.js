
document.addEventListener("DOMContentLoaded", function () {

    console.log("SPACE FRIED CHICKEN: página cargada.");

    // VALIDACIONES DE PRODUCTOS
    const formularios = document.querySelectorAll(".form-producto");

    formularios.forEach(function (formulario) {

        formulario.addEventListener("submit", function (e) {

            const nombre = formulario.querySelector('[name="nombre"]');
            const precio = formulario.querySelector('[name="precio"]');
            const descripcion = formulario.querySelector('[name="descripcion"]');

            if (!nombre.value.trim()) {
                e.preventDefault();
                alert("El nombre del producto es obligatorio.");
                nombre.focus();
                return;
            }

            if (nombre.value.trim().length > 100) {
                e.preventDefault();
                alert("El nombre no puede superar los 100 caracteres.");
                nombre.focus();
                return;
            }

            if (descripcion.value.length > 500) {
                e.preventDefault();
                alert("La descripción no puede superar los 500 caracteres.");
                descripcion.focus();
                return;
            }

            const valorPrecio = Number(precio.value);

            if (
                precio.value === "" ||
                !Number.isFinite(valorPrecio) ||
                valorPrecio <= 0 ||
                valorPrecio > 999999.99
            ) {
                e.preventDefault();
                alert("Ingresa un precio válido mayor que cero.");
                precio.focus();
                return;
            }

        });

    });

});