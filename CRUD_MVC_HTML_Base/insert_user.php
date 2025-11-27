<?php
include('connection.php');

$con = connection();  

// Asegúrate de que solo se procesen los datos si es una solicitud POST

    // Recibe los datos del formulario
$Id = null;
$Id = $_POST['Id'];
$name = $_POST['name'];
$lastname = $_POST['lastname'];
$username = $_POST['username'];
$password = $_POST['password'];
$email = $_POST['email'];

// Inserción de datos en la base de datos
$sql = "INSERT INTO users VALUES ('$Id', '$name', '$lastname', '$username', '$password', '$email')";
$query = mysqli_query($con, $sql);

if($query){
    Header("Location: index.php");
}
?>