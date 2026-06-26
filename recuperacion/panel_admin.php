<?php
include 'conexion.php';

// --- Aprobar solicitud ---
if (isset($_POST['aprobar'])) {
    $email = $_POST['email'];

    // Generar un código aleatorio de 6 caracteres
    $codigo = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6);

    // Actualizar estado en la base de datos
    $update = $conex->prepare("UPDATE estado_solicitud 
                               SET estado='aprobado', codigo=?, fecha_respuesta=NOW(), observaciones='Solicitud aprobada por administrador' 
                               WHERE email=? AND estado='pendiente'");
    $update->bind_param("ss", $codigo, $email);

    if ($update->execute()) {
        echo "<script>alert('✅ Solicitud aprobada. Código generado: $codigo');</script>";
    } else {
        echo "<script>alert('❌ Error al aprobar la solicitud.');</script>";
    }
}

// --- Rechazar solicitud ---
if (isset($_POST['rechazar'])) {
    $email = $_POST['email'];

    $update = $conex->prepare("UPDATE estado_solicitud 
                               SET estado='rechazado', fecha_respuesta=NOW(), observaciones='Solicitud rechazada por el administrador' 
                               WHERE email=? AND estado='pendiente'");
    $update->bind_param("s", $email);
    $update->execute();

    echo "<script>alert('🚫 Solicitud rechazada.');</script>";
}

// --- Mostrar solicitudes ---
$result = $conex->query("SELECT * FROM estado_solicitud ORDER BY fecha_solicitud DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel del Administrador</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<h1>Panel del Administrador - Solicitudes de Recuperación</h1>

<table>
    <tr>
        <th>Email</th>
        <th>Estado</th>
        <th>Código</th>
        <th>Fecha Solicitud</th>
        <th>Fecha Respuesta</th>
        <th>Observaciones</th>
        <th>Acciones</th>
    </tr>

    <?php while ($fila = $result->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($fila['email']) ?></td>
        <td><?= htmlspecialchars($fila['estado']) ?></td>
        <td><?= htmlspecialchars($fila['codigo'] ?? '') ?></td>
        <td><?= htmlspecialchars($fila['fecha_solicitud'] ?? '') ?></td>
        <td><?= htmlspecialchars($fila['fecha_respuesta'] ?? '') ?></td>
        <td><?= htmlspecialchars($fila['observaciones'] ?? '') ?></td>
        <td>
            <?php if ($fila['estado'] === 'pendiente'): ?>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="email" value="<?= $fila['email'] ?>">
                    <button type="submit" name="aprobar" class="aprobar">Aprobar</button>
                </form>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="email" value="<?= $fila['email'] ?>">
                    <button type="submit" name="rechazar" class="rechazar">Rechazar</button>
                </form>
            <?php else: ?>
                <em>-</em>
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
