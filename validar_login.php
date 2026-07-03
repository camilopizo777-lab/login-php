<?php

session_start();

require "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $correo = trim($_POST["correo"]);
    $password = trim($_POST["password"]);

    if (empty($correo) || empty($password)) {
        die("Todos los campos son obligatorios.");
    }


    $consulta = $conexion->prepare("SELECT * FROM usuarios WHERE correo = ?");
    $consulta->execute([$correo]);

    if ($consulta->rowCount() == 1) {

        $usuario = $consulta->fetch(PDO::FETCH_ASSOC);

        if (password_verify($password, $usuario["password"])) {

            $_SESSION["id"] = $usuario["id"];
            $_SESSION["nombre"] = $usuario["nombre"];
            $_SESSION["correo"] = $usuario["correo"];

            header("Location: dashboard.php");
            exit();

        } else {

            echo "Contraseña incorrecta.";

        }

    } else {

        echo "El correo no está registrado.";

    }

} else {

    echo "Acceso no permitido.";

}

?>