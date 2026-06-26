<?php
$DB_HOST = 'localhost';
$DB_NAME = 'escuela';
$DB_USER = 'root';
$DB_PASS = ''; 
$pdo = new PDO("mysql:host=localhost;dbname=escuela;charset=utf8mb4","root","");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
try {
    $pdo = new PDO("mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (Exception $ex) {
    http_response_code(500);
    echo "Error de conexión a la base de datos: " . htmlspecialchars($ex->getMessage());
    exit;
}
