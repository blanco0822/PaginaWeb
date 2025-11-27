<?php
function connection() {
    $host = "localhost"; // El servidor de la base de datos
    $user = "root"; // El usuario de la base de datos
    $pass = ""; // El password de la base de datos
    $bd = "users_crud_php"; // Nombre de la base de datos

    // Crear la conexión
    $connect = mysqli_connect($host, $user, $pass, $bd);

    // Verificar si la conexión fue exitosa
    if (!$connect) {
        die("Conexión fallida: " . mysqli_connect_error());
    }

    return $connect;
}
?>