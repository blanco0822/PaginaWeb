<?php
session_start(); // ¡IMPORTANTE! Debe ser la primera línea del archivo.
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tienda de Zapatos - HDELAM</title>
    <link rel="stylesheet" href="CSS/style.css">
    <script src="https://kit.fontawesome.com/5479734088.js" crossorigin="anonymous"></script>
    <style>
        /* Estilos básicos para las secciones y productos (puedes tenerlos en style.css) */
        .seccion {
            display: none; /* Oculta todas las secciones por defecto */
            padding: 20px;
        }
        .seccion.activa {
            display: block; /* Muestra la sección activa */
        }
        .productos {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
        }
        .producto {
            border: 1px solid #ccc;
            padding: 15px;
            text-align: center;
            width: 200px;
            box-shadow: 2px 2px 5px rgba(0,0,0,0.1);
        }
        .producto img {
            max-width: 100%;
            height: 150px;
            object-fit: cover;
            margin-bottom: 10px;
        }
        .producto h3 {
            font-size: 1.1em;
            margin-bottom: 5px;
        }
        .producto p {
            font-weight: bold;
            color: #60a100;
            margin-bottom: 15px;
        }
        .producto button {
            background-color: #60a100;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 0.9em;
        }
        .producto button:hover {
            background-color: #508a00;
        }

        /* Estilos para el encabezado y navegación */
        .header-top {
            background-color: #333;
            color: white;
            padding: 8px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.9em;
        }
        .header-top-left input {
            padding: 5px;
            border: none;
            border-radius: 3px;
            margin-right: 10px;
        }
        .header-top-right span {
            margin-left: 15px;
        }
        .header-main {
            background-color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
        }
        .logo img {
            height: 40px; /* Ajusta el tamaño del logo */
        }
        .main-nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
        }
        .main-nav li {
            margin-left: 20px;
        }
        .main-nav a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
        }
        .main-nav a:hover {
            color: #60a100;
        }
        /* Estilos del footer */
        .footer {
            background-color: #333;
            color: white;
            padding: 20px;
            text-align: center;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            margin-top: 50px;
        }
        .footer span {
            flex: 1;
            min-width: 250px; /* Asegura que no se superpongan en pantallas pequeñas */
            text-align: left;
        }
        .footer-payment-methods {
            flex: 1;
            min-width: 200px;
            text-align: right;
        }
        .footer-payment-methods img {
            height: 30px;
            margin-left: 10px;
        }

        /* Para la navegación de secciones (TODOS, MUJER, etc.) */
        nav {
            background-color: #333;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            padding: 14px 20px;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
        }

        nav a:hover {
            background-color: #60a100;
        }

        /* --- NUEVOS ESTILOS PARA EL BANNER DE DESCUENTO --- */
        .discount-banner {
            background-color: #60a100; /* Un color verde que combina con tu marca */
            color: white;
            padding: 25px;
            text-align: center;
            margin-bottom: 30px; /* Espacio debajo del banner */
            font-size: 1.3em;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            animation: fadeInScale 0.8s ease-out; /* Animación para una entrada suave */
            max-width: 90%;
            margin-left: auto;
            margin-right: auto;
            margin-top: 20px; /* Espacio desde el header */
        }
        .discount-banner h2 {
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 2em;
            font-weight: bold;
        }
        .discount-banner p {
            margin: 0;
            font-size: 1.1em;
            line-height: 1.5;
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        /* --- FIN NUEVOS ESTILOS --- */
    </style>
</head>
<body>

    <div class="header-top">
        <div class="header-top-left">
            <input type="text" placeholder="Search for products">
            <span><i class="fas fa-phone"></i> (+57) 318 422 40 27</span>
            <span><i class="fas fa-envelope"></i> hdelamonsoporte@gmail.com</span>
        </div>
        <div class="header-top-right">
            <span>Info <i class="fas fa-caret-down"></i></span>
            <span><a href="login.php" style="color:white; text-decoration:none;"><i class="fas fa-user"></i> Login</a></span>
            <span><i class="fas fa-heart"></i></span>
            <span><a href="carritocompras.php" style="color:white; text-decoration:none;"><i class="fas fa-shopping-cart"></i></a></span>
        </div>
    </div>

    <div class="header-main">
        <div class="logo">
            <img src="IMG/logo_hdelam.png" alt="HDELAM Logo">
            <span>HDELAM</span>
        </div>
        <nav class="main-nav">
            
        </nav>
    </div>

    <?php
    // Verificar si el descuento está activo (solo se activa en login.php si el usuario es registrado)
    if (isset($_SESSION['descuento_50_activo']) && $_SESSION['descuento_50_activo'] === true) {
        echo '<div class="discount-banner">';
        echo '<h2>¡BIENVENIDO, USUARIO HDELAM!</h2>';
        echo '<p>¡Felicidades! Disfruta de un **50% DE DESCUENTO** exclusivo en todas tus compras por ser usuario registrado.</p>';
        echo '<p>¡Aprovecha esta oferta por tiempo limitado!</p>';
        echo '</div>';
        // Una vez que el mensaje se muestra, puedes limpiar la variable de sesión
        // para que no se muestre en cada recarga de la página, sino solo después de iniciar sesión.
        unset($_SESSION['descuento_50_activo']);
    }
    ?>

    <div class="header">Bienvenido a HDELAM Shoes</div>

    <nav>
        <a onclick="mostrarSeccion('todos')">TODOS LOS PRODUCTOS</a>
        <a onclick="mostrarSeccion('mujer')">MUJER</a>
        <a onclick="mostrarSeccion('hombre')">HOMBRE</a>
        <a onclick="mostrarSeccion('deportivo')">ZAPATO DEPORTIVO</a>
        <a onclick="mostrarSeccion('casual')">ZAPATO CASUAL</a>
        <a onclick="mostrarSeccion('elegante')">ZAPATO ELEGANTE</a>
        <a href="login.php">VOLVER AL INICIO</a>
    </nav>

    <section id="todos" class="seccion activa">
        <div class="productos">
            <div class="producto"><img src="IMG/zapato1.jpg" alt=""><h3>Zapato de cuero para mujer clásico</h3><p>$120.000</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="1"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato3.jpg" alt=""><h3>Zapato de cuero para mujer Casual</h3><p>$110.000</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="2"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato5.jpg" alt=""><h3>Mocasines Ópalo 2.0 de cuero para mujer</h3><p>$400.000</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="3"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato6.jpg" alt=""><h3>Sandalia Tacón Terra mujer</h3><p>$359.900</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="4"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato7.jpg" alt=""><h3>Sandalia Plana Aviva mujer</h3><p>$299.900</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="5"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato9.jpg" alt=""><h3>Tenis tipo botín zamba mujer</h3><p>$359.900</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="6"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato10.jpg" alt=""><h3>Tenis Orión de lona y cuero mujer</h3><p>$449.900</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="7"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato2.jpg" alt=""><h3>Zapato cuero para hombre clásico</h3><p>$95.000</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="8"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato4.jpg" alt=""><h3>Tenis Duna de cuero para hombre</h3><p>$399.900</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="9"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato8.jpg" alt=""><h3>Mocasines Solan cuero para hombre</h3><p>$389.900</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="10"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato11.jpg" alt=""><h3>Tenis Sahara lona y cuero hombre</h3><p>$449.900</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="11"><button type="submit">Comprar</button></form></div>
        </div>
    </section>

    <section id="mujer" class="seccion">
        <div class="productos">
            <div class="producto"><img src="IMG/zapato1.jpg"><h3>Zapato de cuero para mujer clásico</h3><p>$120.000</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="1"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato3.jpg"><h3>Zapato de cuero para mujer Casual</h3><p>$110.000</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="2"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato5.jpg"><h3>Mocasines Ópalo 2.0 mujer</h3><p>$400.000</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="3"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato6.jpg"><h3>Sandalia Tacón Terra mujer</h3><p>$359.900</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="4"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato7.jpg"><h3>Sandalia Plana Aviva mujer</h3><p>$299.900</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="5"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato9.jpg"><h3>Tenis botín zamba mujer</h3><p>$359.900</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="6"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato10.jpg"><h3>Tenis Orión mujer</h3><p>$449.900</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="7"><button type="submit">Comprar</button></form></div>
        </div>
    </section>

    <section id="hombre" class="seccion">
        <div class="productos">
            <div class="producto"><img src="IMG/zapato2.jpg"><h3>Zapato cuero para hombre clásico</h3><p>$95.000</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="8"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato4.jpg"><h3>Tenis Duna cuero hombre</h3><p>$399.900</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="9"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato8.jpg"><h3>Mocasines Solan hombre</h3><p>$389.900</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="10"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato11.jpg"><h3>Tenis Sahara lona y cuero hombre</h3><p>$449.900</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="11"><button type="submit">Comprar</button></form></div>
        </div>
    </section>

    <section id="deportivo" class="seccion">
        <div class="productos">
            <div class="producto"><img src="IMG/zapato4.jpg"><h3>Tenis Duna hombre</h3><p>$399.900</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="9"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato5.jpg"><h3>Mocasines mujer</h3><p>$400.000</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="3"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato9.jpg"><h3>Tenis botín mujer</h3><p>$359.900</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="6"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato10.jpg"><h3>Tenis Orión mujer</h3><p>$449.900</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="7"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato11.jpg"><h3>Tenis Sahara hombre</h3><p>$449.900</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="11"><button type="submit">Comprar</button></form></div>
        </div>
    </section>

    <section id="casual" class="seccion">
        <div class="productos">
            <div class="producto"><img src="IMG/zapato3.jpg"><h3>Zapato Casual mujer</h3><p>$110.000</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="2"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato7.jpg"><h3>Sandalia Casual mujer</h3><p>$299.900</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="5"><button type="submit">Comprar</button></form></div>
        </div>
    </section>

    <section id="elegante" class="seccion">
        <div class="productos">
            <div class="producto"><img src="IMG/zapato1.jpg"><h3>Zapato Elegante mujer</h3><p>$120.000</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="1"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato2.jpg"><h3>Zapato Elegante hombre</h3><p>$95.000</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="8"><button type="submit">Comprar</button></form></div>
            <div class="producto"><img src="IMG/zapato6.jpg"><h3>Sandalia Tacón Terra mujer</h3><p>$359.900</p><form action="add_to_cart.php" method="post"><input type="hidden" name="product_id" value="4"><button type="submit">Comprar</button></form></div>
        </div>
    </section>

    <div class="footer">
        <span>© 2025 Hdelam Store by Blazcommerce Jo</span>
        <div class="footer-payment-methods">
            <img src="IMG/visa_logo.png" alt="Visa">
            <img src="IMG/afterpay_logo.png" alt="Afterpay">
            <img src="IMG/paypal_logo.png" alt="PayPal">
        </div>
    </div>
    <script>
        // Función JavaScript para mostrar/ocultar secciones
        function mostrarSeccion(idSeccion) {
            // Oculta todas las secciones
            var secciones = document.querySelectorAll('.seccion');
            secciones.forEach(function(seccion) {
                seccion.classList.remove('activa');
            });

            // Muestra la sección deseada
            var seccionActiva = document.getElementById(idSeccion);
            if (seccionActiva) {
                seccionActiva.classList.add('activa');
            }
        }

        // Asegura que la sección "todos" esté activa al cargar la página si no hay hash
        document.addEventListener('DOMContentLoaded', function() {
            if (!window.location.hash) {
                mostrarSeccion('todos');
            } else {
                // Activar la sección basada en el hash si existe (ej. #hombre)
                const targetId = window.location.hash.substring(1); // Remover el '#'
                if (targetId) {
                    mostrarSeccion(targetId);
                }
            }
        });

    </script>
</body>
</html>