<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>HDELAM - Huellas de la Moda</title>
  <link rel="stylesheet" href="CSS/style.css">
  <script src="https://kit.fontawesome.com/5479734088.js" crossorigin="anonymous"></script>
  <style>
    /* Estilos generales para el layout de la página */
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f4f4f4; /* Un fondo claro para la página */
    }

    /* Estilos para la sección "Quiénes Somos" - Mimicando el estilo de un contenedor de login */
    .quienes-somos-container {
        width: 90%; /* Ajustar ancho según el tamaño de la pantalla */
        max-width: 800px; /* Ancho máximo para pantallas grandes */
        margin: 50px auto; /* Centra el contenedor y le da margen superior/inferior */
        padding: 40px;
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        text-align: center; /* Centra el texto dentro del contenedor */
    }

    .quienes-somos-container h2 {
        font-size: 2.5em;
        color: #333;
        margin-bottom: 20px;
    }
    .quienes-somos-container p {
        font-size: 1.1em;
        color: #555;
        line-height: 1.6;
        margin-bottom: 15px; /* Espacio entre párrafos */
    }
    .quienes-somos-container .small-text {
        font-size: 0.9em;
        color: #777;
        margin-top: 30px;
    }

    /* --- Estilos del Header y Footer (para mantener consistencia) --- */
    .header-top { background-color: #333; color: white; padding: 8px 20px; display: flex; justify-content: space-between; align-items: center; font-size: 0.9em; }
    .header-top-left input { padding: 5px; border: none; border-radius: 3px; margin-right: 10px; }
    .header-top-right span { margin-left: 15px; }
    .header-main { background-color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; }
    .logo img { height: 40px; }
    .main-nav ul { list-style: none; margin: 0; padding: 0; display: flex; gap: 20px; }
    .main-nav a { text-decoration: none; color: #333; font-weight: bold; transition: color 0.3s ease; }
    .main-nav a:hover { color: #60a100; }
    .footer { background-color: #333; color: white; padding: 20px; text-align: center; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-top: 50px; }
    .footer span { flex: 1; min-width: 250px; text-align: left; }
    .footer-payment-methods { flex: 1; min-width: 200px; text-align: right; }
    .footer-payment-methods img { height: 30px; margin-left: 10px; }

    /* Estilos del Hero Section para que se vea bien con el nuevo diseño */
    .hero-section {
        background: url('IMG/hero_background.jpg') no-repeat center center/cover; /* Asegúrate de tener una imagen de fondo */
        color: white;
        text-align: center;
        padding: 100px 20px;
        height: 400px; /* Opcional: Altura fija */
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }
    .hero-section h1 {
        font-size: 3.5em;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    }
    .hero-section p {
        font-size: 1.5em;
        margin-bottom: 30px;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    }
    .hero-button {
        background-color: #60a100;
        color: white;
        padding: 15px 30px;
        text-decoration: none;
        border-radius: 5px;
        font-size: 1.2em;
        transition: background-color 0.3s ease;
    }
    .hero-button:hover {
        background-color: #4CAF50;
    }

    /* Estilos para la sección de productos destacados (ejemplo) */
    .featured-products {
        padding: 50px 20px;
        text-align: center;
    }
    .featured-products h2 {
        font-size: 2em;
        color: #333;
        margin-bottom: 20px;
    }
    .featured-products p {
        color: #666;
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
      <span><a href="carritocompras.php"><i class="fas fa-shopping-cart"></i></a></span>
    </div>
  </div>

  <div class="header-main">
    <div class="logo">
      <img src="IMG/logo_hdelam.png" alt="HDELAM Logo">
      <span>HDELAM</span>
    </div>
    <nav class="main-nav">
      <ul>
        <li><a href="inicio.php#hombre">HOMBRE</a></li>
        <li><a href="inicio.php#mujer">MUJER</a></li>
        <li><a href="#quienes-somos">QUIENES SOMOS</a></li>
      </ul>
    </nav>
  </div>

  <main class="home-main-content">
    <div class="hero-section">
      <h1>¡Bienvenido a HDELAM Shoes!</h1>
      <p>Descubre la moda que dejas con cada paso.</p>
      <a href="inicio.php" class="hero-button">Comprar Ahora</a>
    </div>

    <section id="quienes-somos" class="quienes-somos-container">
        <h2>¿Quiénes Somos?</h2>
        <p>
            Somos una plataforma de venta de calzado en cuero comprometida con la excelencia y la satisfacción del cliente. Nuestro objetivo es ofrecer una experiencia de compra intuitiva y eficiente, garantizando que cada paso del proceso sea sencillo y agradable para el consumidor final.
        </p>
        <p>
            Buscamos posicionar nuestra solución como una opción preferida en el competitivo mercado de comercio electrónico, especialmente en el sector de calzado. Nos dedicamos a superar las expectativas, proporcionando productos de calidad y un servicio excepcional.
        </p>
        <p class="small-text">
            "El propósito fundamental de nuestra plataforma es garantizar un sistema de registro de usuarios eficiente y una experiencia de navegación sumamente placentera. Estamos comprometidos con la excelencia para proporcionar a nuestros usuarios la mejor vivencia digital."

    <section class="featured-products">
      <h2>Nuestros Productos Destacados</h2>
      <p>Aquí podrías integrar un carrusel de productos o una cuadrícula de tus calzados más populares.</p>
      <a href="inicio.php" style="display: inline-block; padding: 10px 20px; background-color: #60a100; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px;">Ver Todos los Productos</a>
    </section>

  </main>

  <div class="footer">
    <span>© 2025 Hdelam Store by Blazcommerce Jo</span>
    <div class="footer-payment-methods">
      <img src="IMG/visa_logo.png" alt="Visa">
      <img src="IMG/afterpay_logo.png" alt="Afterpay">
      <img src="IMG/paypal_logo.png" alt="PayPal">
    </div>
  </div>

</body>
</html>