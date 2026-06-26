<?php
// conexion.php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'escuela';

$conex = new mysqli($host, $user, $pass, $db);
if ($conex->connect_errno) {
    http_response_code(500);
    echo "Error de conexión: " . $conex->connect_error;
    exit;
}
$conex->set_charset("utf8mb4");
?>
