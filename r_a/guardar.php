<?php
// guardar.php
require 'config.php';

function bad($msg){
    header('Content-Type: text/plain; charset=utf-8');
    echo $msg;
    exit;
}

// obtener y sanear
$nombre = trim($_POST['nombre'] ?? '');
$apellidos = trim($_POST['apellidos'] ?? '');
$sexo = trim($_POST['sexo'] ?? '');
$dni = trim($_POST['dni'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$fecha_nac = trim($_POST['fecha_nacimiento'] ?? '');
$direccion = trim($_POST['direccion'] ?? '');
$grado = trim($_POST['grado'] ?? '');
$nivel_anios = trim($_POST['nivel_anios'] ?? '');
$nivel_socio = trim($_POST['nivel_socioeconomico'] ?? $_POST['nivel_socio'] ?? '');
$procedencia = trim($_POST['procedencia'] ?? '');
$distrito = trim($_POST['distrito'] ?? '');
$email = trim($_POST['email'] ?? '');
$seccion = trim($_POST['seccion'] ?? '');
$codigo_alumno = trim($_POST['codigo_alumno'] ?? '');

// validaciones básicas
if ($nombre === '' || !preg_match('/^[\p{L}\s\-]+$/u', $nombre)) bad('Nombre inválido.');
if ($apellidos === '' || !preg_match('/^[\p{L}\s\-]+$/u', $apellidos)) bad('Apellidos inválidos.');
if (!in_array($sexo, ['Masculino','Femenino','Otro'])) bad('Sexo inválido.');
if (!preg_match('/^\d{8}$/', $dni)) bad('DNI debe tener 8 dígitos.');
if (!preg_match('/^\d{9}$/', $telefono)) bad('Teléfono debe tener 9 dígitos.');
if (!strtotime($fecha_nac)) bad('Fecha de nacimiento inválida.');
// comprobar edad >= 5 años
$minDate = strtotime('-5 years');
if (strtotime($fecha_nac) > $minDate) bad('El alumno debe tener al menos 5 años.');
if ($direccion === '') bad('Dirección requerida.');
if ($grado === '') bad('Grado requerido.');
if ($nivel_anios === '') bad('Nivel requerido.');
if ($procedencia === '') bad('Procedencia requerida.');
if ($distrito === '') bad('Distrito requerido.');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) bad('Email inválido.');
if ($seccion === '') bad('Sección requerida.');
if ($codigo_alumno === '') bad('Código alumno requerido.');

// insertar de forma segura
try {
    $sql = "INSERT INTO alumnos (nombre, apellidos, sexo, dni, telefono, fecha_nacimiento, direccion, grado, nivel_anios, nivel_socioeconomico, procedencia, distrito, email, seccion, codigo_alumno)
            VALUES (:nombre,:apellidos,:sexo,:dni,:telefono,:fecha_nacimiento,:direccion,:grado,:nivel_anios,:nivel_socio,:procedencia,:distrito,:email,:seccion,:codigo_alumno)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nombre'=>$nombre,
        ':apellidos'=>$apellidos,
        ':sexo'=>$sexo,
        ':dni'=>$dni,
        ':telefono'=>$telefono,
        ':fecha_nacimiento'=>$fecha_nac,
        ':direccion'=>$direccion,
        ':grado'=>$grado,
        ':nivel_anios'=>$nivel_anios,
        ':nivel_socio'=>$nivel_socio,
        ':procedencia'=>$procedencia,
        ':distrito'=>$distrito,
        ':email'=>$email,
        ':seccion'=>$seccion,
        ':codigo_alumno'=>$codigo_alumno
    ]);

    // éxito -> redirigir a listar
    header('Location: listar.php?msg=guardado');
    exit;
} catch (PDOException $ex) {
    if ($ex->getCode() == 23000) {
        bad('Registro duplicado (DNI o Código).');
    }
    bad('Error al guardar: ' . $ex->getMessage());
}
