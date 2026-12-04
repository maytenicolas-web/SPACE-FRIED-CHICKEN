
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPACE FRIED CHICKEN</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>

    <!-- ENCABEZADO -->
    <header class="encabezado">
        <div class="logo">
            <h1>SPACE FRIED CHICKEN</h1>
        </div>

        <nav class="navegacion">
            <a href="#inicio">INICIO</a>
            <a href="#brasa">POLLO A LA BRASA</a>
            <a href="#broaster">POLLO BROASTER</a>
            <a href="#almuerzos">ALMUERZOS</a>
            <a href="#nosotros">NOSOTROS</a>
            <a href="#contacto">CONTACTO</a>
        </nav>
    </header>

    <!-- PORTADA -->
    <section id="inicio" class="portada">
        <div class="contenido-portada">
            <h2>¡BIENVENIDOS A SPACE FRIED CHICKEN!</h2>
            <p>Disfruta del mejor sabor en cada plato.</p>
            <a href="#brasa" class="boton">VER NUESTRO MENÚ</a>
        </div>
    </section>

    <!-- POLLO A LA BRASA -->
    <section id="brasa" class="seccion">
        <h2>POLLO A LA BRASA</h2>

        <div class="productos">

            <div class="producto">
                <img src="{{ asset('img/brasa-arroz.jpeg') }}" alt="Pollo a la brasa con arroz">
                <h3>Pollo a la brasa con arroz</h3>
                <p>Bs 27</p>
            </div>

            <div class="producto">
                <img src="{{ asset('img/brasa-fideo.jpeg') }}" alt="Pollo a la brasa con fideo">
                <h3>Pollo a la brasa con fideo</h3>
                <p>Bs 27</p>
            </div>

            <div class="producto">
                <img src="{{ asset('img/brasa-mixto.jpeg') }}" alt="Pollo a la brasa mixto">
                <h3>Pollo a la brasa mixto</h3>
                <p>Bs 35</p>
            </div>

        </div>
    </section>

    <!-- POLLO BROASTER -->
    <section id="broaster" class="seccion">
        <h2>POLLO A LA BROASTER</h2>

        <div class="productos">

            <div class="producto">
                <img src="{{ asset('img/broaster-arroz.jpg') }}" alt="Pollo broaster con arroz">
                <h3>Pollo broaster con arroz</h3>
                <p>Bs 20</p>
            </div>

            <div class="producto">
                <img src="{{ asset('img/broaster-fideo.jpg') }}" alt="Pollo broaster con fideo">
                <h3>Pollo broaster con fideo</h3>
                <p>Bs 20</p>
            </div>

            <div class="producto">
                <img src="{{ asset('img/broaster-mixto.jpg') }}" alt="Pollo broaster mixto">
                <h3>Pollo broaster mixto</h3>
                <p>Bs 27</p>
            </div>

        </div>
    </section>

    <!-- ALMUERZOS -->
    <section id="almuerzos" class="seccion">

        <div class="encabezado-almuerzos">
            <h2>ALMUERZOS DEL DÍA</h2>
            <h3>¡TU ALMUERZO COMPLETO POR SOLO Bs 15!</h3>
            <p>Una sopita + un segundo a elección.</p>
            <h1>Bs 15</h1>

            <p>
                Rico, completo y económico.
                Pensado especialmente para estudiantes universitarios
                y para quienes buscan comer rico sin gastar mucho.
            </p>

            <h4>¡TÚ ELIGES, NOSOTROS LO PREPARAMOS!</h4>
        </div>

        <div class="almuerzos-contenedor">

            <div class="grupo-almuerzo">
                <h2>ESCOGE TU SOPITA</h2>

                <div class="productos">

                    <div class="producto">
                        <img src="{{ asset('img/sopa-mani.jpg') }}" alt="Sopa de maní">
                        <h3>Sopita de maní</h3>
                    </div>

                    <div class="producto">
                        <img src="{{ asset('img/sopa-zapallo.jpg') }}" alt="Sopa de zapallo">
                        <h3>Sopita de zapallo</h3>
                    </div>

                    <div class="producto">
                        <img src="{{ asset('img/sopa-arroz.jpg') }}" alt="Sopa de arroz">
                        <h3>Sopita de arroz</h3>
                    </div>

                    <div class="producto">
                        <img src="{{ asset('img/sopa-fideo.jpg') }}" alt="Sopa de fideo">
                        <h3>Sopita de fideo</h3>
                    </div>

                </div>
            </div>

            <div class="grupo-almuerzo">
                <h2>ESCOGE TU SEGUNDO</h2>

                <div class="productos">

                    <div class="producto">
                        <img src="{{ asset('img/silpancho.jpg') }}" alt="Silpancho">
                        <h3>Silpancho</h3>
                    </div>

                    <div class="producto">
                        <img src="{{ asset('img/milanesa.jpg') }}" alt="Milanesa">
                        <h3>Milanesa</h3>
                    </div>

                    <div class="producto">
                        <img src="{{ asset('img/minipique.jpg') }}" alt="Mini pique">
                        <h3>Mini pique</h3>
                    </div>

                    <div class="producto">
                        <img src="{{ asset('img/majadito.jpg') }}" alt="Majadito">
                        <h3>Majadito</h3>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- NOSOTROS -->
    <section id="nosotros" class="seccion">
        <h2>¿QUIÉNES SOMOS?</h2>

        <p>
            En <strong>SPACE FRIED CHICKEN</strong> somos un restaurante
            dedicado a ofrecer comida deliciosa, preparada con ingredientes
            de calidad, dedicación y mucho sabor.
        </p>

        <p>
            Nos especializamos en pollo a la brasa, pollo broaster y
            almuerzos económicos, brindando opciones para todos los gustos.
        </p>

        <p>
            Nuestro objetivo es ofrecer una buena atención, platos ricos
            y precios accesibles, especialmente para estudiantes
            universitarios y todas las personas que buscan disfrutar
            de una buena comida.
        </p>

        <h3>¡En SPACE FRIED CHICKEN, comer rico no tiene que costar mucho!</h3>
    </section>

       <!-- CONTACTO -->
    <section id="contacto" class="seccion">
        <h2>CONTÁCTANOS</h2>

        <p>
            ¿Tienes alguna consulta o deseas realizar un pedido?
            ¡Estamos para atenderte!
        </p>

        <h3>HORARIO DE ATENCIÓN</h3>
        <p>De 8:00 a. m. a 12:00 a. m. (medianoche)</p>

        <a href="https://wa.me/59164680516"
           target="_blank"
           class="boton">
            ESCRÍBENOS POR WHATSAPP
        </a>

    </section>