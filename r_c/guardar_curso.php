<?php

require '../r_a/config.php';


function bad($msg){
    // simple -> devuelve al formulario con mensaje (puedes mejorar con sesiones)
    header('Content-Type: text/plain; charset=utf-8');
    echo $msg;
    exit;
}

$codigo = trim($_POST['codigo_alumno'] ?? '');
$nombre = trim($_POST['nombre_alumno'] ?? '');
$curso  = trim($_POST['curso'] ?? '');
$docente= trim($_POST['docente'] ?? '');

if ($codigo === '' || $curso === '' || $docente === '') bad('Complete los campos requeridos');

// verificar que el código exista en tabla alumnos
$stmt = $pdo->prepare("SELECT COUNT(*) FROM alumnos WHERE codigo_alumno = :codigo");
$stmt->execute([':codigo'=>$codigo]);
if ($stmt->fetchColumn() == 0) bad('El código no existe en la base de datos.');

// evitar duplicado (mismo curso para mismo alumno)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM registro_cursos WHERE codigo_alumno = :codigo AND curso = :curso");
$stmt->execute([':codigo'=>$codigo, ':curso'=>$curso]);
if ($stmt->fetchColumn() > 0) bad('Este curso ya fue registrado para ese alumno.');

// insertar
$stmt = $pdo->prepare("INSERT INTO registro_cursos (codigo_alumno, nombre_alumno, curso, docente) VALUES (:codigo, :nombre, :curso, :docente)");
$stmt->execute([
    ':codigo'=>$codigo,
    ':nombre'=>$nombre,
    ':curso'=>$curso,
    ':docente'=>$docente
]);

header('Location: listar_cursos.php?msg=guardado');
exit;
