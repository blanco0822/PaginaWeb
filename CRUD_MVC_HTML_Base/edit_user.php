<?php 

include('connection.php');
$con = connection();

$Id = $_POST['Id'];
$name = $_POST['name'];
$lastname = $_POST['lastname'];
$username = $_POST['username'];
$password = $_POST['password'];
$email = $_POST['email'];

// Inserción de datos en la base de datos
$sql = "UPDATE users SET name='$name', lastname='$lastname', username='$username', password='$password', email='$email' WHERE Id='$Id'";
$query = mysqli_query($con, $sql);

if($query){
    Header("Location: index.php");
}
?>