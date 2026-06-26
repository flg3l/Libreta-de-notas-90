<?php
header('Content-Type: application/json; charset=utf-8');
require 'conexion.php';

$input = trim($_GET['codigo'] ?? '');

if ($input === '') {
    echo json_encode(['ok'=>false,'error'=>'Código o DNI vacío']);
    exit;
}

/* ===============================
   1️⃣ INTENTAR COMO CÓDIGO
================================ */
$stmt = $conex->prepare("
    SELECT codigo_alumno
    FROM alumnos
    WHERE codigo_alumno = ?
    LIMIT 1
");
$stmt->bind_param('s', $input);
$stmt->execute();
$res = $stmt->get_result();

if ($row = $res->fetch_assoc()) {
    // 👉 ES CÓDIGO
    $codigo = $row['codigo_alumno'];
} else {

    /* ===============================
       2️⃣ SI NO ES CÓDIGO → DNI
    ================================ */
    $stmt = $conex->prepare("
        SELECT codigo_alumno
        FROM alumnos
        WHERE dni = ?
        LIMIT 1
    ");
    $stmt->bind_param('s', $input);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        $codigo = $row['codigo_alumno'];
    } else {
        echo json_encode(['ok'=>false,'error'=>'Alumno no encontrado']);
        exit;
    }
}

/* ===============================
   3️⃣ DATOS DEL ALUMNO
================================ */
$stmt = $conex->prepare("
    SELECT 
        CONCAT(nombre,' ',apellidos) AS nombre,
        grado,
        seccion
    FROM alumnos
    WHERE codigo_alumno = ?
");
$stmt->bind_param('s', $codigo);
$stmt->execute();
$res = $stmt->get_result();
$alumno = $res->fetch_assoc();

/* ===============================
   4️⃣ CURSOS
================================ */
$stmt = $conex->prepare("
    SELECT curso, docente
    FROM registro_cursos
    WHERE codigo_alumno = ?
");
$stmt->bind_param('s', $codigo);
$stmt->execute();
$res = $stmt->get_result();

$cursos = [];
while ($r = $res->fetch_assoc()) {
    $cursos[$r['curso']] = [
        'curso' => $r['curso'],
        'docente' => $r['docente'],
        'nota1'=>0,'nota2'=>0,'nota3'=>0,
        'nota4'=>0,'nota5'=>0,'nota6'=>0,
        'nota7'=>0,'nota8'=>0,'nota9'=>0,
        'prom1'=>0,'prom2'=>0,'prom3'=>0,'prom_final'=>0
    ];
}

/* ===============================
   5️⃣ NOTAS
================================ */
$stmt = $conex->prepare("
    SELECT *
    FROM registro_notas
    WHERE codigo_alumno = ?
");
$stmt->bind_param('s', $codigo);
$stmt->execute();
$res = $stmt->get_result();

while ($r = $res->fetch_assoc()) {
    if (isset($cursos[$r['curso']])) {
        $cursos[$r['curso']] = array_merge($cursos[$r['curso']], $r);
    }
}

/* ===============================
   6️⃣ RESPUESTA
================================ */
echo json_encode([
    'ok'=>true,
    'codigo'=>$codigo,
    'nombre'=>$alumno['nombre'],
    'grado'=>$alumno['grado'],
    'seccion'=>$alumno['seccion'],
    'cursos'=>array_values($cursos)
], JSON_UNESCAPED_UNICODE);
