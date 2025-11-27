<?php
session_start(); // Inicia la sesión.
include('connection.php'); // Incluye tu archivo de conexión.

$con = connection(); // Obtiene la conexión a la base de datos.

// Inicializa el carrito si no existe o está vacío, y redirige si es necesario.
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: carritocompras.php');
    exit();
}

$cart_products = [];
$total_cart_price = 0;

// Obtener detalles de los productos del carrito de la base de datos.
$product_ids = array_keys($_SESSION['cart']);
$ids_in_query = implode(",", array_map('intval', $product_ids));

$sql = "SELECT id, name, price, image_path FROM products WHERE id IN ($ids_in_query)";
$query = mysqli_query($con, $sql);

if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $product_id = $row['id'];
        $quantity = $_SESSION['cart'][$product_id];
        $subtotal = $row['price'] * $quantity;

        $cart_products[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'price' => $row['price'],
            'image_path' => $row['image_path'],
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
        $total_cart_price += $subtotal;
    }
} else {
    echo "Error al obtener detalles de productos del carrito: " . mysqli_error($con);
}

$user_data = [ // Inicializar datos del usuario vacíos o con valores de sesión/POST
    'name' => '',
    'lastname' => '',
    'email' => '',
    'cedula' => '', // Mantener estos campos para el formulario
    'address' => '',
    'phone' => ''
];

// Lógica para buscar usuario por CORREO ELECTRÓNICO si se envió el formulario de búsqueda
if (isset($_POST['search_email']) && !empty($_POST['email_search_input'])) {
    $search_email = mysqli_real_escape_string($con, $_POST['email_search_input']);
    // Solo seleccionamos las columnas que sabemos que existen en la tabla 'users'
    $sql_user = "SELECT name, lastname, email FROM users WHERE email = '$search_email'";
    $query_user = mysqli_query($con, $sql_user);

    if ($query_user && mysqli_num_rows($query_user) > 0) {
        $found_user = mysqli_fetch_assoc($query_user);
        $user_data['name'] = $found_user['name'];
        $user_data['lastname'] = $found_user['lastname'];
        $user_data['email'] = $found_user['email'];
        // Los campos 'cedula', 'address', 'phone' NO se pre-rellenan desde 'users'
        // pero se dejan vacíos para que el usuario los complete.
        echo "<script>alert('¡Usuario encontrado! Nombre, Apellido y Email pre-rellenados. Por favor, complete su Cédula, Dirección y Teléfono.');</script>";
    } else {
        echo "<script>alert('Correo electrónico no encontrado. Por favor, complete todos sus datos.');</script>";
        $user_data['email'] = $search_email; // Mantener el email buscado
    }
} else if (isset($_SESSION['user_email'])) { // Si el usuario ya inició sesión y tenemos su email en sesión
    $search_email = mysqli_real_escape_string($con, $_SESSION['user_email']);
    $sql_user = "SELECT name, lastname, email FROM users WHERE email = '$search_email'";
    $query_user = mysqli_query($con, $sql_user);
    if ($query_user && mysqli_num_rows($query_user) > 0) {
        $found_user = mysqli_fetch_assoc($query_user);
        $user_data['name'] = $found_user['name'];
        $user_data['lastname'] = $found_user['lastname'];
        $user_data['email'] = $found_user['email'];
        // Si el usuario está logueado, podríamos tener más datos en la sesión
        // pero para evitar el error de columna, solo pre-rellenamos lo que sabemos que está en 'users'.
    }
}

mysqli_close($con); // Cierra la conexión a la base de datos.
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - HDELAM</title>
    <link rel="stylesheet" href="CSS/style.css">
    <script src="https://kit.fontawesome.com/5479734088.js" crossorigin="anonymous"></script>
    <style>
        /* Estilos generales para el checkout */
        .checkout-container {
            width: 80%;
            margin: 50px auto;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            background-color: #fff;
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }
        .checkout-section {
            flex: 1;
            min-width: 300px;
        }
        .checkout-section h2 {
            color: #333;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .checkout-section label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }
        .checkout-section input[type="text"],
        .checkout-section input[type="email"],
        .checkout-section input[type="number"],
        .checkout-section select {
            width: calc(100% - 22px); /* Ajustar padding */
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1em;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .search-email-group {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .search-email-group button {
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .search-email-group button:hover {
            background-color: #0056b3;
        }
        .order-summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .order-summary-table th, .order-summary-table td {
            border: 1px solid #eee;
            padding: 10px;
            text-align: left;
        }
        .order-summary-table th {
            background-color: #f8f8f8;
        }
        .order-total {
            text-align: right;
            font-size: 1.3em;
            font-weight: bold;
            margin-top: 20px;
        }
        .checkout-submit-button {
            width: 100%;
            padding: 15px;
            background-color: #60a100;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1.2em;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 20px;
        }
        .checkout-submit-button:hover {
            background-color: #4CAF50;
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
    <div class="checkout-container">
        <div class="checkout-section">
            <h2>Datos de Contacto y Envío</h2>
            <form action="checkout.php" method="POST">
                <div class="form-group search-email-group">
                    <label for="email_search_input">Correo Electrónico:</label>
                    <input type="email" id="email_search_input" name="email_search_input" placeholder="Introduce tu correo electrónico" value="<?= htmlspecialchars($user_data['email']) ?>">
                    <button type="submit" name="search_email">Buscar</button>
                </div>
            </form>

            <form action="pago_realizado.php" method="POST">
                <div class="form-group">
                    <label for="name">Nombre:</label>
                    <input type="text" id="name" name="name" value="<?= htmlspecialchars($user_data['name']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="lastname">Apellido:</label>
                    <input type="text" id="lastname" name="lastname" value="<?= htmlspecialchars($user_data['lastname']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($user_data['email']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="cedula">Cédula:</label>
                    <input type="text" id="cedula" name="cedula" value="<?= htmlspecialchars($user_data['cedula']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="address">Dirección de Envío:</label>
                    <input type="text" id="address" name="address" value="<?= htmlspecialchars($user_data['address']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="phone">Teléfono:</label>
                    <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($user_data['phone']) ?>" required>
                </div>

                <h2>Método de Pago</h2>
                <div class="form-group">
                    <label for="payment_method">Selecciona Método de Pago:</label>
                    <select id="payment_method" name="payment_method" required>
                        <option value="">Selecciona...</option>
                        <option value="cash_on_delivery">Pago Contra Entrega</option>
                        <option value="credit_card">Tarjeta de Crédito (Simulado)</option>
                        <option value="paypal">PayPal (Simulado)</option>
                    </select>
                </div>

                <input type="hidden" name="cart_products_json" value="<?= htmlspecialchars(json_encode($cart_products)) ?>">
                <input type="hidden" name="total_price" value="<?= $total_cart_price ?>">

                <button type="submit" class="checkout-submit-button">Confirmar Pedido y Pagar</button>
            </form>
        </div>

        <div class="checkout-section">
            <h2>Resumen del Pedido</h2>
            <table class="order-summary-table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cant.</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_products as $product): ?>
                        <tr>
                            <td><?= htmlspecialchars($product['name']) ?></td>
                            <td><?= $product['quantity'] ?></td>
                            <td>$<?= number_format($product['subtotal'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="order-total">
                Total a Pagar: $<?= number_format($total_cart_price, 0, ',', '.') ?>
            </div>
        </div>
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