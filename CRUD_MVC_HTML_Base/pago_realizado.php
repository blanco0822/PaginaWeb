<?php
session_start(); // Inicia la sesión.

// NO se incluye connection.php porque no interactuaremos con la base de datos para guardar la orden.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recoger los datos del formulario de checkout directamente de POST
    // No es necesario escapar con mysqli_real_escape_string porque no los insertaremos en BD.
    $customer_name = $_POST['name'] ?? '';
    $customer_lastname = $_POST['lastname'] ?? '';
    $customer_email = $_POST['email'] ?? '';
    $customer_cedula = $_POST['cedula'] ?? '';
    $shipping_address = $_POST['address'] ?? '';
    $customer_phone = $_POST['phone'] ?? '';
    $payment_method = $_POST['payment_method'] ?? '';
    $total_price = floatval($_POST['total_price'] ?? 0);
    $cart_products_json = $_POST['cart_products_json'] ?? '[]';
    $cart_products = json_decode($cart_products_json, true); // Decodificar el JSON de productos

    // Validar si el carrito está vacío o si los productos no pudieron decodificarse
    // Si no hay productos, redirige al carrito.
    if (empty($cart_products) || !is_array($cart_products)) {
        header('Location: carritocompras.php');
        exit();
    }

    // Como no vamos a guardar la orden en la base de datos,
    // simplemente consideramos el "pago" (confirmación) como exitoso.
    $order_placed = true;
    unset($_SESSION['cart']); // Vaciar el carrito después de la "confirmación" exitosa.

} else {
    // Si se accede directamente a pago_realizado.php sin un POST, redirigir
    header('Location: inicio.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido Confirmado - HDELAM</title>
    <link rel="stylesheet" href="CSS/style.css">
    <script src="https://kit.fontawesome.com/5479734088.js" crossorigin="anonymous"></script>
    <style>
        .confirmation-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 40px;
            background-color: #f9f9f9;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        .confirmation-container h1 {
            color: #60a100;
            margin-bottom: 25px;
            font-size: 2.5em;
        }
        .confirmation-container p {
            font-size: 1.2em;
            color: #555;
            margin-bottom: 15px;
        }
        .confirmation-container .order-details {
            background-color: #fff;
            border: 1px solid #ddd;
            padding: 20px;
            margin-top: 30px;
            border-radius: 8px;
            text-align: left;
        }
        .confirmation-container .order-details h3 {
            color: #333;
            margin-bottom: 15px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .confirmation-container .order-details p span {
            font-weight: bold;
            color: #333;
        }
        .back-to-shop-button {
            display: inline-block;
            margin-top: 40px;
            padding: 15px 30px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 1.1em;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        .back-to-shop-button:hover {
            background-color: #0056b3;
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
                <li><a href="#">QUIENES SOMOS</a></li>
                <li><a href="home.php">INICIO</a></li>
                <li><a href="index.php">ADMIN USUARIOS</a></li>
            </ul>
        </nav>
    </div>
    <div class="confirmation-container">
        <?php if ($order_placed): ?>
            <h1>¡Pedido Confirmado!</h1>
            <p>Gracias por tu compra en HDELAM. Tu pedido ha sido procesado (simulado).</p>
            <p>Un resumen de tu pedido se enviará a tu correo electrónico: <span><?= htmlspecialchars($customer_email) ?></span></p>

            <div class="order-details">
                <h3>Detalles del Cliente y Envío</h3>
                <p><strong>Nombre Completo:</strong> <?= htmlspecialchars($customer_name) ?> <?= htmlspecialchars($customer_lastname) ?></p>
                <p><strong>Cédula:</strong> <?= htmlspecialchars($customer_cedula) ?></p>
                <p><strong>Dirección:</strong> <?= htmlspecialchars($shipping_address) ?></p>
                <p><strong>Teléfono:</strong> <?= htmlspecialchars($customer_phone) ?></p>
                <p><strong>Método de Pago:</strong> <?= htmlspecialchars($payment_method) ?></p>
                <p><strong>Total Pagado:</strong> $<?= number_format($total_price, 0, ',', '.') ?></p>

                <h4>Productos en este Pedido:</h4>
                <ul>
                    <?php if (!empty($cart_products)): ?>
                        <?php foreach ($cart_products as $item): ?>
                            <li><?= htmlspecialchars($item['name']) ?> (x<?= $item['quantity'] ?>) - $<?= number_format($item['subtotal'], 0, ',', '.') ?></li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li>No hay productos en el resumen del pedido.</li>
                    <?php endif; ?>
                </ul>
            </div>
            <a href="inicio.php" class="back-to-shop-button">Continuar Comprando</a>
        <?php else: ?>
            <h1>Error al Procesar el Pedido</h1>
            <p>Lo sentimos, hubo un problema al procesar tu pedido. Por favor, intenta de nuevo o contacta a soporte.</p>
            <a href="checkout.php" class="back-to-shop-button">Volver al Checkout</a>
        <?php endif; ?>
    </div>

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