<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>


    <link rel="stylesheet" href="css/style-register.css">
</head>
<body>

    <div class="contenedor">

        <h2>Crear Cuenta</h2>

        <form action="validar_register.php" method="POST" id="formRegistro">

            <label for="nombre">Nombre Completo</label>
            <input
                type="text"
                id="nombre"
                name="nombre"
                placeholder="Ingrese su nombre completo"
                required
            >

            <label for="correo">Correo Electrónico</label>
            <input
                type="email"
                id="correo"
                name="correo"
                placeholder="Ingrese su correo"
                required
            >

            <label for="password">Contraseña</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Ingrese su contraseña"
                required
            >

            <label for="confirmar">Confirmar Contraseña</label>
            <input
                type="password"
                id="confirmar"
                name="confirmar"
                placeholder="Confirme su contraseña"
                required
            >

            <button type="submit">
                Registrarse
            </button>

        </form>

        <p>
            ¿Ya tienes una cuenta?
            <a href="login.php">Iniciar sesión</a>
        </p>

    </div>

    <script src="js/script-register.js"></script>

</body>
</html>