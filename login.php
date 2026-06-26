<?php

session_start();

if (!empty($_POST["btningresar"])) {
    if (empty($_POST["email"]) || empty($_POST["password"])) {
        echo '<div class="alert alert-danger">LOS CAMPOS ESTÁN VACÍOS</div>';
    } else {
        $conexion = new mysqli('localhost', 'root', '', 'registro');

        if ($conexion->connect_errno) {
            die('Error en la conexión a la base de datos: ' . $conexion->connect_error);
        }

        $email = $conexion->real_escape_string($_POST["email"]); 
        $password = $conexion->real_escape_string($_POST["password"]); 

        $sql = $conexion->query("SELECT * FROM datos WHERE email='$email' AND contraseña='$password'");

        if ($sql->num_rows > 0) {
            $_SESSION["email"] = $email; // Almacena el nombre de usuario en una sesión
            header("location: http://localhost/pag77/usuarios/user.php");
            exit;
        } else {
            echo '<div class="alert alert-danger">ACCESO DENEGADO</div>';
        }

        $conexion->close();
    }
}
?>
