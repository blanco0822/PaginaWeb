<?php
session_start(); // Inicia la sesión para poder acceder a $_SESSION
include('connection.php'); // Incluye tu archivo de conexión a la base de datos

// Verifica que los datos necesarios para actualizar el carrito han sido enviados
if (isset($_POST['product_id']) && isset($_POST['quantity'])) {
    $product_id = intval($_POST['product_id']); // Asegura que es un entero
    $quantity = intval($_POST['quantity']);     // Asegura que es un entero

    // Asegúrate de que la cantidad no sea menor que 1
    if ($quantity < 1) {
        $quantity = 1;
    }

    // Si el carrito existe y el producto está en el carrito, actualiza la cantidad
    if (isset($_SESSION['cart']) && array_key_exists($product_id, $_SESSION['cart'])) {
        $_SESSION['cart'][$product_id] = $quantity;
        // Opcional: podrías añadir un mensaje de éxito aquí a la sesión
        // $_SESSION['message'] = "Cantidad de producto actualizada.";
    } else {
        // Opcional: Manejar el caso en que el producto no está en el carrito o el carrito no existe
        // Podrías añadirlo si no existe, o mostrar un error.
        // Por ahora, si no existe en el carrito, no haremos nada para evitar añadirlo "por error" con el botón de actualización.
        // $_SESSION['error'] = "El producto no se encontró en el carrito para actualizar.";
    }
} else {
    // Opcional: Mensaje de error si no se recibieron los datos esperados
    // $_SESSION['error'] = "Datos insuficientes para actualizar el carrito.";
}

// Redirige de vuelta a la página del carrito
header("Location: carritocompras.php");
exit(); // Es importante usar exit() después de un header() para asegurar que el script se detenga
?>