<?php
    include('connection.php');
    $con = connection();

    $Id=$_GET['Id'];

    $sql="SELECT * FROM users WHERE Id='$Id'";
    $query=mysqli_query($con, $sql);

    $row=mysqli_fetch_array($query);
?>

<!DOCTYPE html>


<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="css/style.css" rel="stylesheet">
     <h1>Editar datos</h1>

</head>



<body>
    <div class="users-form">
        <form action="edit_user.php" method="POST">
            <input type="hidden" name="Id" value="<?= $row['Id']?>"> 
            <input type="text" name="name" placeholder="Nombre" value="<?= $row['name']?>">
            <input type="text" name="lastname" placeholder="Apellidos" value="<?= $row['lastname']?>">
            <input type="text" name="username" placeholder="Username" value="<?= $row['username']?>">
            <input type="text" name="password" placeholder="Password" value="<?= $row['password']?>">
            <input type="text" name="email" placeholder="Email" value="<?= $row['email']?>">

                <input type="submit" value="modificar información">
            </form>
        </div>
    </body>
</html>
