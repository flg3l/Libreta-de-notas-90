<?php
// guardar_notas.php
header('Content-Type: application/json; charset=utf-8');
require 'conexion.php';

$codigo = $_POST['codigo'] ?? '';
$codigo = trim($codigo);
if ($codigo === '') {
    echo json_encode(['ok'=>false,'error'=>'Código vacío']);
    exit;
}

/* ✅ FUNCIÓN PROMEDIO - DEBE ESTAR FUERA DEL WHILE */
function prom($a, $b, $c) {
    $arr = [];
    foreach ([$a, $b, $c] as $v) {
        if ($v !== null) $arr[] = $v;
    }
    if (!count($arr)) return null;
    return round(array_sum($arr) / count($arr), 2);
}

$i = 0;
$updated = 0;

$conex->begin_transaction();

try {
    while (isset($_POST["curso_$i"])) {

        $curso = trim($_POST["curso_$i"]);

        // ✅ CAPTURAR LAS 9 NOTAS
        $notas = [];
        for ($n = 1; $n <= 9; $n++) {
            $raw = $_POST["nota{$n}_{$i}"] ?? '';
            $val = trim($raw);
            $notas[$n] = ($val === '') ? null : floatval($val);
        }

        // ✅ VALIDACIÓN 0–20
        foreach ($notas as $v) {
            if ($v !== null && ($v < 0 || $v > 20)) {
                throw new Exception("Nota inválida en el curso: $curso");
            }
        }

        $prom1 = prom($notas[1], $notas[2], $notas[3]);
        $prom2 = prom($notas[4], $notas[5], $notas[6]);
        $prom3 = prom($notas[7], $notas[8], $notas[9]);

        // ✅ PROMEDIO FINAL
        $finales = array_filter([$prom1, $prom2, $prom3], fn($v) => $v !== null);
        $promf = count($finales)
            ? round(array_sum($finales) / count($finales), 2)
            : null;

        $sql = "
            INSERT INTO registro_notas (
                codigo_alumno, curso,
                nota1, nota2, nota3,
                nota4, nota5, nota6,
                nota7, nota8, nota9,
                prom1, prom2, prom3, prom_final
            ) VALUES (
                ?, ?,
                NULLIF(?,''), NULLIF(?,''), NULLIF(?, ''),
                NULLIF(?,''), NULLIF(?,''), NULLIF(?, ''),
                NULLIF(?,''), NULLIF(?,''), NULLIF(?, ''),
                NULLIF(?,''), NULLIF(?,''), NULLIF(?,''), NULLIF(?, '')
            )
            ON DUPLICATE KEY UPDATE
                nota1 = VALUES(nota1),
                nota2 = VALUES(nota2),
                nota3 = VALUES(nota3),
                nota4 = VALUES(nota4),
                nota5 = VALUES(nota5),
                nota6 = VALUES(nota6),
                nota7 = VALUES(nota7),
                nota8 = VALUES(nota8),
                nota9 = VALUES(nota9),
                prom1 = VALUES(prom1),
                prom2 = VALUES(prom2),
                prom3 = VALUES(prom3),
                prom_final = VALUES(prom_final)
        ";

        $stmt = $conex->prepare($sql);
        if (!$stmt) {
            throw new Exception("Error en prepare: " . $conex->error);
        }

        $params = [$codigo, $curso];
        for ($n = 1; $n <= 9; $n++) {
            $params[] = $notas[$n] === null ? '' : (string)$notas[$n];
        }

        $params[] = $prom1 === null ? '' : (string)$prom1;
        $params[] = $prom2 === null ? '' : (string)$prom2;
        $params[] = $prom3 === null ? '' : (string)$prom3;
        $params[] = $promf === null ? '' : (string)$promf;

        $stmt->bind_param(
            'ss' . str_repeat('s', 13),
            ...$params
        );

        if (!$stmt->execute()) {
            throw new Exception("Error al guardar: " . $stmt->error);
        }

        $updated++;
        $i++;
    }

    $conex->commit();

    echo json_encode([
        'ok' => true,
        'updated' => $updated
    ]);

} catch (Exception $ex) {

    $conex->rollback();

    echo json_encode([
        'ok' => false,
        'error' => $ex->getMessage()
    ]);
}
