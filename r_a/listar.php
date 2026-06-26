<?php
// listar.php
require 'config.php';

// parámetros de búsqueda/orden
$q = trim($_GET['q'] ?? '');
$order = preg_replace('/[^a-zA-Z0-9_]/','', $_GET['order'] ?? 'id');
$dir = strtoupper($_GET['dir'] ?? 'DESC');
if (!in_array($dir, ['ASC','DESC'])) $dir = 'DESC';

// columnas permitidas para ordenar
$allowed = ['id','nombre','apellidos','dni','grado','codigo_alumno','creado_en'];
if (!in_array($order, $allowed)) $order = 'id';

$params = [];
$sql = "SELECT id, nombre, apellidos, sexo, dni, telefono, fecha_nacimiento, direccion, grado, nivel_anios, nivel_socioeconomico, procedencia, distrito, email, seccion, codigo_alumno, creado_en
        FROM alumnos";

if ($q !== '') {
    $sql .= " WHERE nombre LIKE :q OR apellidos LIKE :q OR dni LIKE :q OR codigo_alumno LIKE :q";
    $params[':q'] = "%{$q}%";
}

$sql .= " ORDER BY {$order} {$dir} LIMIT 1000"; // límite por seguridad

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Listado de Alumnos</title>
  <style>
    body{font-family:Arial,Helvetica,sans-serif;padding:18px;background:#f7fafc}
    .wrap{max-width:1150px;margin:auto;background:#fff;padding:16px;border-radius:10px;box-shadow:0 6px 20px rgba(2,6,23,0.06)}
    .tools{display:flex;gap:8px;align-items:center;margin-bottom:12px}
    table{width:100%;border-collapse:collapse}
    th,td{padding:8px;border-bottom:1px solid #e6eef6;text-align:left;font-size:13px}
    th{background:#f1f5f9}
    a.sort{color:#0b5cff;text-decoration:none}
    .small{font-size:12px;color:#556}
  </style>
</head>
<body>
  <div class="wrap">
    <h2>Registros de Alumnos</h2>
    <div class="tools">
      <form method="get" style="display:flex;gap:8px;align-items:center">
        <input type="text" name="q" placeholder="Buscar por nombre, apellido, DNI o código" value="<?php echo htmlspecialchars($q) ?>" style="padding:8px;width:420px;border:1px solid #d6e0ec;border-radius:6px">
        <button type="submit" style="padding:8px 12px;background:#2b6df6;color:#fff;border:none;border-radius:6px">Buscar</button>
      </form>
      <div style="margin-left:auto">
        <a href="registro_alumnos.html" style="padding:8px 12px;background:#10b981;color:#fff;border-radius:6px;text-decoration:none">Nuevo registro</a>
      </div>
    </div>

    <table>
      <thead>
        <tr>
          <th><a class="sort" href="?order=id&dir=<?php echo $dir==='ASC'?'DESC':'ASC' ?>">#</a></th>
          <th><a class="sort" href="?order=nombre&dir=<?php echo $dir==='ASC'?'DESC':'ASC' ?>">Nombre</a></th>
          <th>Apellidos</th>
          <th>DNI</th>
          <th>Teléfono</th>
          <th>Grado</th>
          <th>Sección</th>
          <th>Código</th>
          <th>Fecha Nac.</th>
          <th class="small">Creado</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rows)): ?>
          <tr><td colspan="10">No hay registros.</td></tr>
        <?php else: ?>
          <?php foreach($rows as $r): ?>
            <tr>
              <td><?php echo $r['id'] ?></td>
              <td><?php echo htmlspecialchars($r['nombre']) ?></td>
              <td><?php echo htmlspecialchars($r['apellidos']) ?></td>
              <td><?php echo htmlspecialchars($r['dni']) ?></td>
              <td><?php echo htmlspecialchars($r['telefono']) ?></td>
              <td><?php echo htmlspecialchars($r['grado']) ?></td>
              <td><?php echo htmlspecialchars($r['seccion']) ?></td>
              <td><?php echo htmlspecialchars($r['codigo_alumno']) ?></td>
              <td><?php echo htmlspecialchars($r['fecha_nacimiento']) ?></td>
              <td class="small"><?php echo htmlspecialchars($r['creado_en']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
