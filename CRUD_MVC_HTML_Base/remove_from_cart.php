<?php
session_start(); // ¡Debe ser la primera línea del archivo!

// Verifica si se recibió un ID de producto para eliminar
if (isset($_GET['id'])) {
    $product_id_to_remove = intval($_GET['id']); // Asegura que es un entero

    // Verifica si el carrito existe y si el producto está en él
    if (isset($_SESSION['cart']) && isset($_SESSION['cart'][$product_id_to_remove])) {
        // Elimina el producto del carrito
        unset($_SESSION['cart'][$product_id_to_remove]);
    }
}

// Redirige de vuelta a la página del carrito después de la eliminación
header('Location: carritocompras.php');
exit(); // Termina el script
?>