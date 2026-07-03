<?php

session_start();


if (!isset($_SESSION["id"])) {

    header("Location: login.php");
    exit();

}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Principal</title>

    <link rel="stylesheet" href="css/style-dash.css">

</head>
<body>

<div class="contenedor">

    <h1>Bienvenido</h1>

    <h2><?php echo $_SESSION["nombre"]; ?></h2>

    <p>Has iniciado sesión correctamente.</p>

    <a href="logout.php">
        <button>Cerrar Sesión</button>
    </a>

</div>

</body>
</html>