

<?php
session_start(); // Inicia la sesión para poder acceder a $_SESSION
include('connection.php'); // Incluye tu archivo de conexión

$con = connection(); // Obtiene la conexión a la base de datos

// Inicializa el carrito si no existe en la sesión
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

$cart_products = array();
$total_cart_price = 0;

// Si el carrito no está vacío, recorremos los IDs de los productos en la sesión
if (!empty($_SESSION['cart'])) {
    // Obtenemos los IDs de los productos que están en el carrito
    $product_ids = array_keys($_SESSION['cart']);
    // Convertimos los IDs a un formato seguro para la consulta SQL (ej. "1,2,3")
    $ids_in_query = implode(",", array_map('intval', $product_ids));

    // Consultamos la base de datos para obtener los detalles de esos productos
    // Asegúrate de que tu tabla 'products' tenga las columnas 'id', 'name', 'price', 'image_path'
    $sql = "SELECT id, name, price, image_path FROM products WHERE id IN ($ids_in_query)";
    $query = mysqli_query($con, $sql);

    if ($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $product_id = $row['id'];
            $quantity = $_SESSION['cart'][$product_id];
            $subtotal = $row['price'] * $quantity;
            $total_cart_price += $subtotal;

            // Almacenamos los detalles del producto junto con la cantidad y subtotal
            $cart_products[] = array(
                'id' => $row['id'],
                'name' => $row['name'],
                'price' => $row['price'],
                'image_path' => $row['image_path'],
                'quantity' => $quantity,
                'subtotal' => $subtotal
            );
        }
    } else {
        echo "Error al obtener detalles de productos del carrito: " . mysqli_error($con);
    }
}

// Cierra la conexión a la base de datos
mysqli_close($con);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tu Carrito de Compras - HDELAM</title>
    <link rel="stylesheet" href="CSS/style.css">
    <script src="https://kit.fontawesome.com/5479734088.js" crossorigin="anonymous"></script>
    <style>
        /* Estilos específicos para el carrito, puedes integrarlos en style.css */
        .cart-container {
            width: 80%;
            margin: 50px auto;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            background-color: #fff;
        }
        .cart-container h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .cart-table th, .cart-table td {
            border: 1px solid #eee;
            padding: 12px;
            text-align: left;
            vertical-align: middle;
        }
        .cart-table th {
            background-color: #f8f8f8;
            font-weight: bold;
            color: #555;
        }
        .cart-table img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
        }
        .cart-item-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .cart-item-name {
            font-weight: bold;
            color: #333;
        }
        .cart-quantity input {
            width: 60px;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            text-align: center;
        }
        .cart-actions a {
            background-color: #dc3545; /* Rojo para eliminar */
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.9em;
            transition: background-color 0.3s ease;
        }
        .cart-actions a:hover {
            background-color: #c82333;
        }
        .cart-summary {
            text-align: right;
            font-size: 1.2em;
            font-weight: bold;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        .cart-empty-message {
            text-align: center;
            padding: 50px;
            font-size: 1.2em;
            color: #777;
        }
        .continue-shopping {
            display: block;
            text-align: center;
            margin-top: 30px;
        }
        .continue-shopping a {
            background-color: #60a100;
            color: white;
            padding: 12px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 1.1em;
            transition: background-color 0.3s ease;
        }
        .continue-shopping a:hover {
            background-color: #4CAF50;
        }
        .checkout-button {
            background-color: #007bff;
            color: white;
            padding: 15px 30px;
            border-radius: 5px;
            font-size: 1.2em;
            transition: background-color 0.3s ease;
            /* Estos estilos hacen que el enlace se vea como un botón */
            display: inline-block;
            text-decoration: none;
        }
        .checkout-button:hover {
            background-color: #0056b3;
        }
        .cart-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            align-items: center; /* Align items vertically */
        }

        /* --- Estilos del Footer --- */
        .footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 50px; /* Adjust as needed for spacing */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .footer span {
            margin-bottom: 10px;
        }

        .footer-payment-methods img {
            height: 30px; /* Adjust size of payment logos */
            margin: 0 5px;
            vertical-align: middle; /* Align images better */
        }
        /* --- Fin Estilos del Footer --- */

        /* Styles for the new header content (moved from home.php) */
        .header-top {
            background-color: #333; /* Dark color */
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
            height: 40px; /* Adjust this to make logos smaller as discussed */
            width: auto;
        }
        .logo span {
            font-size: 1.5em;
            font-weight: bold;
            margin-left: 10px;
        }
        .main-nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            gap: 20px;
        }
        .main-nav a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
            transition: color 0.3s ease;
        }
        .main-nav a:hover {
            color: #60a100; /* Example hover color */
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
    <div class="cart-container">
        <h1>Tu Carrito de Compras HDELAM</h1>

        <?php if (empty($cart_products)): ?>
            <p class="cart-empty-message">Tu carrito de compras está vacío.</p>
            <div class="continue-shopping">
                <a href="inicio.php">Continuar Comprando</a>
            </div>
        <?php else: ?>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_products as $product): ?>
                        <tr>
                            <td>
                                <div class="cart-item-info">
                                    <img src="<?= $product['image_path'] ?>" alt="<?= $product['name'] ?>">
                                    <span class="cart-item-name"><?= $product['name'] ?></span>
                                </div>
                            </td>
                            <td>$<?= number_format($product['price'], 0, ',', '.') ?></td>
                            <td class="cart-quantity">
                                <form action="update_cart.php" method="POST">
                                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                    <input type="number" name="quantity" value="<?= $product['quantity'] ?>" min="1" onchange="this.form.submit()">
                                    <button type="submit" style="display:none;"></button>
                                </form>
                            </td>
                            <td>$<?= number_format($product['subtotal'], 0, ',', '.') ?></td>
                            <td class="cart-actions">
                                <a href="remove_from_cart.php?id=<?= $product['id'] ?>">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="cart-summary">
                Total del Carrito: $<?= number_format($total_cart_price, 0, ',', '.') ?>
            </div>

            <div class="cart-buttons">
                <a href="inicio.php" class="continue-shopping-button">Continuar Comprando</a>
                <a href="checkout.php" class="checkout-button">Proceder al Pago</a>
            </div>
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