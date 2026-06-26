<?php
// exportar_csv_general.php
//https://getcomposer.org/download/
// Recibir JSON enviado desde fetch()
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

// Validación
if (!$data || !is_array($data)) {
    die("No se recibieron datos válidos.");
}

// Crear nombre del archivo
$filename = "notas_filtradas_" . date("Ymd_His") . ".csv";

// Encabezados para descarga
header("Content-Type: text/csv; charset=UTF-8");
header("Content-Disposition: attachment; filename=$filename");

// Abrir salida
$fp = fopen("php://output", "w");

// BOM UTF-8 (evita errores de tildes en Excel)
fprintf($fp, chr(0xEF).chr(0xBB).chr(0xBF));

// Encabezados de columnas
$headers = [
    "Código", "Alumno", "Curso", "Docente",
    "N1", "N2", "N3", "Prom T1",
    "N4", "N5", "N6", "Prom T2",
    "N7", "N8", "N9", "Prom T3",
    "Prom Final"
];
fputcsv($fp, $headers);

// Escribir datos
foreach ($data as $r) {
    fputcsv($fp, [
        $r['codigo_alumno'],
        $r['nombre_alumno'],
        $r['curso'],
        $r['docente'],
        $r['nota1'] ?? '',
        $r['nota2'] ?? '',
        $r['nota3'] ?? '',
        $r['prom1'] ?? '',
        $r['nota4'] ?? '',
        $r['nota5'] ?? '',
        $r['nota6'] ?? '',
        $r['prom2'] ?? '',
        $r['nota7'] ?? '',
        $r['nota8'] ?? '',
        $r['nota9'] ?? '',
        $r['prom3'] ?? '',
        $r['prom_final'] ?? ''
    ]);
}

fclose($fp);
exit;
?>
