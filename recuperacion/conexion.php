<?php
// ==== DATOS DE CONEXIÓN ====
$host = "localhost";     // Servidor local
$user = "root";          // Usuario de MySQL (por defecto en XAMPP)
$pass = "";              // Contraseña (deja vacío si no tienes)
$db   = "registro";     // Nombre de la base de datos

// ==== CONEXIÓN ====
$conex = mysqli_connect($host, $user, $pass, $db);

// ==== VERIFICACIÓN ====
if (!$conex) {
    die("<h3 style='color:red; text-align:center; margin-top:20px;'>❌ Error al conectar con la base de datos:</h3> " . mysqli_connect_error());
}

// Opcional: establecer el conjunto de caracteres a UTF-8
mysqli_set_charset($conex, "utf8mb4");
?>
