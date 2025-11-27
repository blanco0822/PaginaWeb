<?php
session_start(); // Inicia la sesión. ¡Debe ser la primera línea del archivo!

// Verifica si se recibió un product_id por POST
if (isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']); // Asegura que es un entero

    // Inicializa el carrito si no existe en la sesión
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    // Si el producto ya está en el carrito, incrementa la cantidad
    // Si no, lo añade con cantidad 1
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }

    // Redirige al usuario a la página del carrito
    header('Location: carritocompras.php');
    exit(); // Termina el script después de la redirección
} else {
    // Si no se proporcionó un product_id, redirige a la página de inicio o muestra un error
    header('Location: inicio.php');
    exit();
}
?>
