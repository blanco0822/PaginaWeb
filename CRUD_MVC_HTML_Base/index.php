<?php
include('connection.php');  // Verifica que este archivo esté en la misma carpeta
$con = connection();  // Llama a la función connection()

$sql = "SELECT * FROM users"; // definiendo que seleccione la informacion de nuestra base de datos
$query = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PERFIL DEL USUARIO - HDELAM</title>
  <link rel="stylesheet" href="CSS/style.css">
  <script src="https://kit.fontawesome.com/5479734088.js" crossorigin="anonymous"></script>
  <style>
    /* Estilos generales del header y footer (copiados de login.php) */
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #f4f4f4; /* Fondo suave como el de login.php */
        display: flex;
        flex-direction: column; /* Para organizar header, main y footer */
        min-height: 100vh;
    }

    .header-top {
        background-color: #333;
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
        height: 40px;
        margin-right: 10px;
    }
    .logo span {
        font-weight: bold;
        font-size: 1.5em;
        color: #000;
    }
    .main-nav ul {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
    }
    .main-nav ul li {
        margin-left: 30px;
    }
    .main-nav ul li a {
        text-decoration: none;
        color: #333;
        font-weight: bold;
        transition: color 0.3s;
    }
    .main-nav ul li a:hover {
        color: #60a100;
    }

    /* Contenedor principal para el contenido de index.php (similar al de login.php) */
    .admin-main-content {
        flex-grow: 1; /* Para que ocupe el espacio restante */
        display: flex;
        flex-direction: column; /* Para que los formularios y tablas se apilen */
        align-items: center;
        padding: 50px 20px;
        max-width: 1200px; /* Ancho máximo para el contenido */
        margin: 0 auto; /* Centrar el contenido */
        gap: 30px; /* Espacio entre secciones */
        background-color: #ffffff; /* Fondo blanco para el contenido */
        border-radius: 8px; /* Bordes redondeados */
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); /* Sombra suave */
        margin-top: 30px; /* Margen para separarlo del header */
        margin-bottom: 30px; /* Margen para separarlo del footer */
    }
    
    .users-form h1, .users-table h2 {
        text-align: center;
        color: #333;
        margin-bottom: 25px;
        font-size: 2em;
    }

    .users-form form {
        background-color: #f8f8f8;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        width: 100%;
        max-width: 450px; /* Ancho del formulario */
        margin: 0 auto; /* Centrar el formulario dentro de su div */
        display: flex;
        flex-direction: column;
        gap: 15px; /* Espacio entre inputs */
    }

    .users-form input[type="text"],
    .users-form input[type="email"],
    .users-form input[type="password"] {
        width: calc(100% - 22px);
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 1em;
    }

    .users-form input[type="submit"] {
        padding: 12px 20px;
        background-color: #000; /* Botón negro */
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1.1em;
        font-weight: bold;
        transition: background-color 0.3s;
        margin-top: 15px;
    }
    .users-form input[type="submit"]:hover {
        background-color: #333;
    }

    .users-table {
        width: 100%;
        max-width: 1000px; /* Ancho máximo para la tabla */
        overflow-x: auto; /* Para tablas grandes en pantallas pequeñas */
    }

    .users-table table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        background-color: #fff;
        border-radius: 8px;
        overflow: hidden; /* Para que los bordes redondeados se apliquen */
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .users-table th, .users-table td {
        padding: 12px 15px;
        border: 1px solid #eee;
        text-align: left;
    }
    .users-table thead th {
        background-color: #f2f2f2;
        font-weight: bold;
        color: #333;
    }
    .users-table tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    .users-table tbody tr:hover {
        background-color: #f1f1f1;
    }
    .users-table--edit, .users-table--delete {
        display: inline-block;
        padding: 8px 12px;
        border-radius: 5px;
        text-decoration: none;
        color: white;
        font-size: 0.9em;
        font-weight: bold;
        transition: background-color 0.3s;
    }
    .users-table--edit {
        background-color: #007bff;
    }
    .users-table--edit:hover {
        background-color: #0056b3;
    }
    .users-table--delete {
        background-color: #dc3545;
        margin-left: 5px;
    }
    .users-table--delete:hover {
        background-color: #c82333;
    }

    /* Footer (copiado de login.php) */
    .footer {
        background-color: #333;
        color: white;
        text-align: center;
        padding: 20px;
        font-size: 0.9em;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        margin-top: auto; /* Empuja el footer al final de la página */
    }
    .footer span {
        flex: 1;
        min-width: 250px;
        text-align: left;
    }
    .footer-payment-methods {
        flex: 1;
        min-width: 200px;
        text-align: right;
    }
    .footer-payment-methods img {
        height: 25px;
        margin-left: 15px;
    }

    /* Responsividad básica */
    @media (max-width: 768px) {
        .header-top, .header-main {
            flex-direction: column;
            text-align: center;
        }
        .header-top-right {
            margin-top: 10px;
        }
        .main-nav ul {
            flex-direction: column;
            margin-top: 15px;
        }
        .main-nav ul li {
            margin: 5px 0;
        }
        .admin-main-content {
            padding: 30px 15px;
            margin-top: 20px;
            margin-bottom: 20px;
        }
        .users-form form, .users-table {
            max-width: 100%;
        }
        .footer {
            flex-direction: column;
        }
        .footer-payment-methods {
            margin-top: 15px;
        }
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
            <span><a href="carritocompras.php"><i class="fas fa-shopping-cart"></i></a></span>
        </div>
    </div>

    <div class="header-main">
        <div class="logo">
            <img src="IMG/logo_hdelam.png" alt="HDELAM Logo"> <span>HDELAM</span>
        </div>
        <nav class="main-nav">
            <ul>
                <li><a href="inicio.php#hombre">HOMBRE</a></li>
                <li><a href="inicio.php#mujer">MUJER</a></li>
                <li><a href="home.php#quienes-somos">QUIENES SOMOS</a></li>
                <li><a href="inicio.php">VISITAR TIENDA</a></li>
                <li><a href="index.php">ADMIN USUARIOS</a></li> </ul>
        </nav>
    </div>
    <main class="admin-main-content">
        <div class="users-form">
            <form action="insert_user.php" method="POST" autocomplete="off">
                <h1>Registrar usuario HDELAM</h1>
                <input type="text" name="name" placeholder="Nombre" required>
                <input type="text" name="lastname" placeholder="Apellido" required>
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="submit" value="Agregar usuario">
            </form>
        </div>
        
        <div class="users-table">
            <h2>USUARIOS REGISTRADOS</h2>
            <table>
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>Email</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody> 
                    <?php while($row = mysqli_fetch_array($query)): ?>
                    <tr>
                        <th><?= $row['Id'] ?> </th>
                        <th><?= $row['name'] ?> </th>
                        <th><?= $row['lastname'] ?></th>
                        <th><?= $row['username'] ?></th>
                        <th><?= $row['password'] ?></th>
                        <th><?= $row['email'] ?></th>
                        <th><a href="update.php?Id=<?= $row['Id'] ?>" class="users-table--edit">Editar</a></th>
                        <th><a href="delete_user.php?Id=<?= $row['Id'] ?>" class="users-table--delete">Eliminar</a></th>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>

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