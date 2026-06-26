<?php
require '../r_a/config.php';

$codigo = trim($_GET['codigo'] ?? '');
header('Content-Type: application/json; charset=utf-8');

if ($codigo === '') {
    echo json_encode(['ok'=>false,'error'=>'Código vacío']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT nombre 
        FROM alumnos 
        WHERE codigo_alumno = :codigo 
        LIMIT 1
    ");
    $stmt->execute([':codigo'=>$codigo]);
    $row = $stmt->fetch();

    if ($row) {
        echo json_encode(['ok'=>true,'nombre'=>$row['nombre']]);
    } else {
        echo json_encode(['ok'=>false,'error'=>'No encontrado']);
    }

} catch (Exception $ex) {
    echo json_encode(['ok'=>false,'error'=>'Error servidor']);
}
