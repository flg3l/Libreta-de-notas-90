<?php
// api_listar_notas.php
header('Content-Type: application/json; charset=utf-8');
require 'conexion.php';

$codigo = $_GET['codigo'] ?? '';
$codigo = trim($codigo);

if ($codigo === '') {

    // ✅ LISTAR TODO (máx. 500 filas)
    $sql = "
        SELECT 
            rn.codigo_alumno,
            CONCAT(a.nombre, ' ', a.apellidos) AS nombre_alumno,
            a.grado,
            a.seccion,

            rn.curso,
            rc.docente,

            rn.nota1, rn.nota2, rn.nota3, rn.prom1,
            rn.nota4, rn.nota5, rn.nota6, rn.prom2,
            rn.nota7, rn.nota8, rn.nota9, rn.prom3,
            rn.prom_final

        FROM registro_notas rn

        INNER JOIN registro_cursos rc
            ON rn.codigo_alumno = rc.codigo_alumno
            AND rn.curso = rc.curso

        INNER JOIN alumnos a
            ON a.codigo_alumno = rn.codigo_alumno

        ORDER BY rn.codigo_alumno
        LIMIT 500
    ";

    $res = $conex->query($sql);

} else {

    // ✅ LISTAR POR CÓDIGO DE ALUMNO
    $sql = "
        SELECT 
            rn.codigo_alumno,
            CONCAT(a.nombre, ' ', a.apellidos) AS nombre_alumno,
            a.grado,
            a.seccion,

            rn.curso,
            rc.docente,

            rn.nota1, rn.nota2, rn.nota3, rn.prom1,
            rn.nota4, rn.nota5, rn.nota6, rn.prom2,
            rn.nota7, rn.nota8, rn.nota9, rn.prom3,
            rn.prom_final

        FROM registro_notas rn

        INNER JOIN registro_cursos rc
            ON rn.codigo_alumno = rc.codigo_alumno
            AND rn.curso = rc.curso

        INNER JOIN alumnos a
            ON a.codigo_alumno = rn.codigo_alumno

        WHERE rn.codigo_alumno = ?
        ORDER BY rn.curso
    ";

    $stmt = $conex->prepare($sql);
    $stmt->bind_param('s', $codigo);
    $stmt->execute();
    $res = $stmt->get_result();
}

$data = [];
while ($r = $res->fetch_assoc()) {
    $data[] = $r;
}

echo json_encode([
    'ok' => true,
    'data' => $data
], JSON_UNESCAPED_UNICODE);
