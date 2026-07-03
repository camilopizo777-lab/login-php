<?php

require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $correo = trim($_POST["correo"]);
    $password = $_POST["password"];
    $confirmar = $_POST["confirmar"];


    if (empty($nombre) || empty($correo) || empty($password) || empty($confirmar)) {
        die("Todos los campos son obligatorios.");
    }


    if ($password != $confirmar) {
        die("Las contraseñas no coinciden.");
    }


    $consulta = $conexion->prepare("SELECT id FROM usuarios WHERE correo = ?");
    $consulta->execute([$correo]);

    if ($consulta->rowCount() > 0) {
        die("Este correo ya está registrado.");
    }


    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $sql = $conexion->prepare("INSERT INTO usuarios(nombre, correo, password) VALUES (?, ?, ?)");

    if ($sql->execute([$nombre, $correo, $passwordHash])) {

        echo "<script>
            alert('Usuario registrado correctamente');
            window.location='login.php';
        </script>";

    } else {

        echo "Error al registrar.";

    }

}

?>