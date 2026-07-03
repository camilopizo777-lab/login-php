<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>

    <link rel="stylesheet" href="css/style-login.css">
</head>
<body>

<div class="contenedor">

    <h2>Iniciar Sesión</h2>

    <form action="validar_login.php" method="POST">

        <label>Correo Electrónico</label>

        <input
            type="email"
            name="correo"
            placeholder="Ingrese su correo"
            required
        >

        <label>Contraseña</label>

        <input
            type="password"
            name="password"
            placeholder="Ingrese su contraseña"
            required
        >

        <button type="submit">
            Ingresar
        </button>

    </form>

    <p>
        ¿No tienes cuenta?
        <a href="register.php">Registrarse</a>
    </p>

</div>

<script src="js/script-login.js"></script>

</body>
</html>