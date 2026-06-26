<?php
require '../r_a/config.php';

header('Content-Type: application/json; charset=utf-8');

$codigo = trim($_GET['codigo'] ?? '');

if ($codigo === '') {
    echo json_encode(['ok'=>false,'error'=>'Código vacío']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT 
            CONCAT(nombre, ' ', apellidos) AS nombre,
            grado,
            seccion
        FROM alumnos
        WHERE codigo_alumno = :codigo
        LIMIT 1
    ");

    $stmt->execute([':codigo'=>$codigo]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        echo json_encode([
            'ok'      => true,
            'nombre'  => $row['nombre'],
            'grado'   => $row['grado'],
            'seccion' => $row['seccion']
        ], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(['ok'=>false,'error'=>'Alumno no encontrado']);
    }

} catch (Exception $e) {
    echo json_encode(['ok'=>false,'error'=>'Error del servidor']);
}
// fetch de notas (ya existente)
fetch('api_listar_notas.php?codigo=' + codigo)
  .then(r => r.json())
  .then(resp => {
     // aquí ya pintas cursos y notas
  });

// fetch adicional SOLO para grado y sección
fetch('api_datos_alumno.php?codigo=' + codigo)
  .then(r => r.json())
  .then(resp => {
    if (!resp.ok) return;

    document.getElementById('infoAlumno').innerHTML += `
      <br><b>Grado:</b> ${resp.grado}
      <b>Sección:</b> ${resp.seccion}
    `;
  });
