

<?php
session_start(); // Inicia la sesión al principio del archivo

include('connection.php'); // Incluye tu archivo de conexión
$con = connection();       // Obtiene la conexión a la base de datos

$message = ''; // Variable para almacenar mensajes de error o éxito del login
$newsletter_error = ''; // Variable para almacenar mensajes de error del newsletter

// Lógica para manejar el formulario del newsletter (SIGN UP)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['newsletter_signup'])) {
    $email_newsletter = $_POST['email_newsletter'] ?? '';

    // Verificar que el campo de correo electrónico del newsletter no esté vacío
    if (!empty($email_newsletter)) {
        // Redirigir al archivo de registro (index.php)
        // Puedes pasar el email como parámetro GET si luego quieres pre-rellenarlo en index.php
        // header('Location: index.php?email=' . urlencode($email_newsletter));
        header('Location: index.php'); // Redirección simple sin pre-rellenar
        exit();
    } else {
        // Si el correo electrónico del newsletter está vacío, puedes guardar un mensaje de error
        // que luego se mostrará en la página.
        $_SESSION['newsletter_error'] = "Por favor, introduce tu correo electrónico para suscribirte.";
        // Puedes redirigir de nuevo a login.php para mostrar el error
        header('Location: login.php'); // Redirigimos al mismo login.php para mostrar el error.
        exit();
    }
}

// Lógica para manejar el formulario de LOGIN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_submit'])) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? ''; // En un entorno real, las contraseñas deben estar hasheadas

    // Consulta para verificar si el usuario existe y las credenciales son correctas
    // ¡ADVERTENCIA!: Esta es una consulta SQL básica y es vulnerable a inyección SQL.
    // En producción, DEBES usar sentencias preparadas para prevenir inyección SQL.
    $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $query = mysqli_query($con, $sql);

    if ($query && mysqli_num_rows($query) === 1) {
        // Usuario encontrado y credenciales correctas
        $user = mysqli_fetch_assoc($query);

        // Establecer variables de sesión
        $_SESSION['user_id'] = $user['Id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['logged_in'] = true;
        $_SESSION['descuento_50_activo'] = true; // Activa la bandera de descuento para usuarios registrados

        // Redirigir a inicio.php
        header('Location: inicio.php');
        exit();
    } else {
        // Credenciales incorrectas
        $message = '<div class="login-error-message">Email o contraseña incorrectos.</div>';
    }
}

// Recuperar el error del newsletter si existe
if (isset($_SESSION['newsletter_error'])) {
    $newsletter_error = $_SESSION['newsletter_error'];
    unset($_SESSION['newsletter_error']); // Limpiar el error después de recuperarlo
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HDELAM - Huellas de la Moda</title>
    <link rel="stylesheet" href="CSS/style.css">
    <script src="https://kit.fontawesome.com/5479734088.js" crossorigin="anonymous"></script>
    <style>
        /* Estilos específicos para la página principal */

        /* Header */
        .header-top {
            background-color: #333; /* Color oscuro similar al de la imagen */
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
            height: 40px; /* Ajusta el tamaño de tu logo */
            margin-right: 10px;
        }
        .logo span {
            font-weight: bold;
            font-size: 1.5em;
            color: #000; /* Color del texto del logo */
        }
        .main-nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
        }
        .main-nav ul li {
            margin-left: 30px;
        }
        .main-nav ul li a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
            transition: color 0.3s;
        }
        .main-nav ul li a:hover {
            color: #60a100; /* Color verde de tu marca */
        }

        /* Hero Section (Banner principal) */
        .hero-section {
            background-image: url('IMG/banner_hdelam.jpg'); /* Necesitarás una imagen de fondo similar a la tuya */
            background-size: cover;
            background-position: center;
            color: white;
            text-align: center;
            padding: 100px 20px;
            position: relative; /* Para el overlay */
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5); /* Overlay oscuro para que el texto resalte */
        }
        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            margin: 0 auto;
        }
        .hero-content h1 {
            font-size: 2.8em;
            margin-bottom: 15px;
            line-height: 1.2;
        }
        .hero-content p {
            font-size: 1.2em;
            margin-bottom: 30px;
        }
        .newsletter-form input[type="email"] {
            padding: 12px 15px;
            border: none;
            border-radius: 5px;
            width: 60%;
            max-width: 300px;
            margin-right: 10px;
        }
        .newsletter-form button {
            padding: 12px 25px;
            background-color: #60a100; /* Color verde de tu marca */
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .newsletter-form button:hover {
            background-color: rgb(129, 0, 101); /* Morado de tu marca */
        }
        .newsletter-error { /* Estilo para el mensaje de error del newsletter */
            color: yellow;
            margin-top: 10px;
            font-size: 0.9em;
            font-weight: bold;
        }

        /* Main Content - Login Section */
        .main-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 50px 20px;
            max-width: 1200px;
            margin: 0 auto;
            gap: 40px;
            flex-grow: 1; /* Permite que el main-container ocupe el espacio restante */
        }
        .info-left {
            flex: 1;
            min-width: 300px;
        }
        .info-left .logo-small img {
            height: 60px; /* Tamaño para el logo del footer */
            margin-bottom: 10px;
        }
        .info-left .logo-small span {
            font-weight: bold;
            font-size: 1.8em;
            color: #000;
        }
        .info-left p {
            margin-top: 20px;
            color: #555;
            line-height: 1.6;
        }
        .social-icons a {
            display: inline-block;
            margin-right: 15px;
            margin-top: 20px;
            color: #333;
            font-size: 1.5em;
            text-decoration: none;
        }
        .contact-info {
            margin-top: 20px;
            color: #555;
        }
        .contact-info div {
            margin-bottom: 10px;
        }
        .login-form-container {
            flex: 1;
            background-color: #f8f8f8;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            max-width: 400px; /* Ajusta el ancho del formulario */
        }
        .login-form-container h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
            font-size: 2em;
        }
        .login-form-container .form-group {
            margin-bottom: 20px;
        }
        .login-form-container label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        .login-form-container input[type="email"],
        .login-form-container input[type="password"] {
            width: calc(100% - 20px);
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
        }
        .login-form-container .options {
            display: flex;
            justify-content: space-between;
            font-size: 0.9em;
            margin-bottom: 25px;
        }
        .login-form-container .options label {
            font-weight: normal;
            cursor: pointer;
        }
        .login-form-container .options a {
            color: #60a100;
            text-decoration: none;
        }
        .login-form-container button {
            width: 100%;
            padding: 15px;
            background-color: #000; /* Botón negro como en tu imagen */
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .login-form-container button:hover {
            background-color: #333;
        }
        /* Estilo para el mensaje de error del login */
        .login-error-message {
            color: red;
            text-align: center;
            margin-bottom: 15px; /* Añade espacio debajo del mensaje */
            font-weight: bold;
        }


        /* Footer */
        .footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 0.9em;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        .footer-payment-methods img {
            height: 25px; /* Ajusta el tamaño de los logos de pago */
            margin-left: 15px;
        }

        /* Responsividad básica */
        @media (max-width: 768px) {
            .header-top, .header-main {
                flex-direction: column;
                text-align: center;
            }
            .header-top-right {
                margin-top: 10px;
            }
            .main-nav ul {
                flex-direction: column;
                margin-top: 15px;
            }
            .main-nav ul li {
                margin: 5px 0;
            }
            .hero-content h1 {
                font-size: 2em;
            }
            .newsletter-form input[type="email"],
            .newsletter-form button {
                width: 80%;
                margin: 5px auto;
                display: block;
            }
            .main-container {
                flex-direction: column;
                align-items: center;
            }
            .info-left, .login-form-container {
                width: 100%;
                max-width: 400px;
                margin-bottom: 30px;
            }
            .footer {
                flex-direction: column;
            }
            .footer-payment-methods {
                margin-top: 15px;
            }
        }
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
            <span><i class="fas fa-user"></i></span>
            <span><i class="fas fa-heart"></i></span>
            <span><i class="fas fa-shopping-cart"></i></span>
        </div>
    </div>

    <div class="header-main">
        <div class="logo">
            <img src="IMG/logo_hdelam.png" alt="HDELAM Logo"> <span>HDELAM</span>
        </div>
        <nav class="main-nav">
            <ul>
                <li><a href="inicio.php#hombre">HOMBRE</a></li>
                <li><a href="inicio.php#mujer">MUJER</a></li>
                <li><a href="home.php#quienes-somos">QUIENES SOMOS</a></li>
                <li><a href="inicio.php">VISITAR TIENDA</a></li>
                <li><a href="index.php">ADMIN USUARIOS</a></li>
            </ul>
        </nav>
    </div>

    <div class="hero-section">
        <div class="hero-content">
            <h1>Manejamos la mejor calidad de calzado, se uno de nuestros usuarios , y obtendrás los mejores precios.</h1>
            <p>Bienvenidos a Hdelam( Huellas de la Moda).</p>
            <p>Suscribete para recibir ofertas especiales y las últimas tendencias.</p>
            <form class="newsletter-form" action="login.php" method="POST">
                <input type="email" name="email_newsletter" placeholder="Your Email" required>
                <button type="submit" name="newsletter_signup">SIGN UP</button>
            </form>
            <?php
            // Mostrar mensaje de error del newsletter si existe
            if (!empty($newsletter_error)) {
                echo '<p class="newsletter-error">' . htmlspecialchars($newsletter_error) . '</p>';
            }
            ?>
        </div>
    </div>

    <div class="main-container">
        <div class="info-left">
            <div class="logo-small">
                <img src="IMG/logo_hdelam.png" alt="HDELAM Logo Pequeño">
                <span>HDELAM <br>HUELLAS DE LA MODA</span>
            </div>
            <p>Zapatillos que expresan tu actitud. En Hdelam, cada paso cuenta.</p>
            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-x-twitter"></i></a> <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
            <div class="contact-info">
                <div><i class="fas fa-phone"></i> +57 318 422 40 27</div>
                <div><i class="fas fa-envelope"></i> hdelamonsoporte@gmail.com</div>
            </div>
        </div>

        <div class="login-form-container">
            <h2>LOGIN</h2>
            <?php if (!empty($message)): ?>
                <?= $message ?>
            <?php endif; ?>
            <form action="login.php" method="POST"> <div class="form-group">
                    <label for="login-email">Email *</label>
                    <input type="email" id="login-email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="login-password">Password *</label>
                    <input type="password" id="login-password" name="password" required>
                </div>
                <div class="options">
                    <label><input type="checkbox" name="remember"> Remember me</label>
                    <a href="#">Forgot password!</a>
                </div>
                <button type="submit" name="login_submit">INICIAR SESION</button>
            </form>
        </div>
    </div>

    <div class="footer">
        <span>© 2025 Hdelam Store by Blazcommerce Jo</span>
        <div class="footer-payment-methods">
            <img src="IMG/visa_logo.png" alt="Visa"> <img src="IMG/afterpay_logo.png" alt="Afterpay">
            <img src="IMG/paypal_logo.png" alt="PayPal">
        </div>
    </div>

    <script src="https://kit.fontawesome.com/5479734088.js" crossorigin="anonymous"></script>
</body>
</html>