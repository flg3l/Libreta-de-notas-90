<?php
require '../r_a/config.php';

$stmt = $pdo->query("SELECT codigo_alumno, nombre_alumno, curso, docente, creado_en FROM registro_cursos ORDER BY creado_en DESC");
$rows = $stmt->fetchAll();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=registro_cursos.csv');

$out = fopen('php://output','w');
fputcsv($out, ['Código','Alumno','Curso','Docente','Creado']);
foreach($rows as $r) {
    fputcsv($out, [$r['codigo_alumno'],$r['nombre_alumno'],$r['curso'],$r['docente'],$r['creado_en']]);
}
fclose($out);
exit;
