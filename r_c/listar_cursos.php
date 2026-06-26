<?php
// listar_cursos.php
require '../r_a/config.php';

$q = trim($_GET['q'] ?? '');
$params = [];
$sql = "SELECT * FROM registro_cursos";
if ($q !== '') {
  $sql .= " WHERE codigo_alumno LIKE :q OR nombre_alumno LIKE :q OR curso LIKE :q";
  $params[':q'] = "%$q%";
}
$sql .= " ORDER BY creado_en DESC LIMIT 1000";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Registro Cursos</title>
<style>
body{font-family:Arial;padding:16px;background:#f7fafc}
.wrap{max-width:1000px;margin:auto;background:#fff;padding:14px;border-radius:10px}
table{width:100%;border-collapse:collapse}
th,td{padding:8px;border-bottom:1px solid #eef2f7}
th{background:#f1f5f9}
.tools{display:flex;gap:8px;margin-bottom:10px}
</style>
</head>
<body>
<div class="wrap">
  <h2>Registros de Cursos</h2>
  <div class="tools">
    <form method="get"><input name="q" placeholder="Buscar" value="<?php echo htmlspecialchars($q) ?>"><button>Buscar</button></form>
    <div style="margin-left:auto">
      <a href="registro_cursos.html">Nuevo</a>
      <a href="exportar_cursos.php" style="margin-left:8px">Exportar CSV</a>
    </div>
  </div>
  <table>
    <thead><tr><th>#</th><th>Código</th><th>Alumno</th><th>Curso</th><th>Docente</th><th>Creado</th></tr></thead>
    <tbody>
      <?php if (empty($rows)): ?>
        <tr><td colspan="6">No hay registros.</td></tr>
      <?php else: foreach($rows as $r): ?>
        <tr>
          <td><?php echo $r['id'] ?></td>
          <td><?php echo htmlspecialchars($r['codigo_alumno']) ?></td>
          <td><?php echo htmlspecialchars($r['nombre_alumno']) ?></td>
          <td><?php echo htmlspecialchars($r['curso']) ?></td>
          <td><?php echo htmlspecialchars($r['docente']) ?></td>
          <td><?php echo $r['creado_en'] ?></td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>
