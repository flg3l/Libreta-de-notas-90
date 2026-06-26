<?php
include("conexion.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'], $_POST['codigo'], $_POST['nuevaPass'])) {
    $email = trim($_POST['email']);
    $codigo = trim($_POST['codigo']);
    $nuevaPass = trim($_POST['nuevaPass']);

    // Verificar si el código está aprobado y no usado
    $query = "SELECT * FROM estado_solicitud 
              WHERE email = ? AND codigo = ? AND estado = 'aprobado' AND usado = 0 
              LIMIT 1";
    $stmt = $conex->prepare($query);
    $stmt->bind_param("ss", $email, $codigo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        // Código válido → actualizar contraseña en tabla datos
        $updatePass = "UPDATE `datos` SET `contraseña` = ? WHERE `email` = ?";
$stmt2 = $conex->prepare($updatePass);
$stmt2->bind_param("ss", $nuevaPass, $email);
$stmt2->execute();

// Verifica si realmente actualizó algo
if ($stmt2->affected_rows > 0) {
    echo "<script>alert('✅ Contraseña actualizada correctamente.');</script>";
} else {
    echo "<script>alert('⚠️ No se encontró el usuario o no se actualizó la contraseña.');</script>";
}

        // Marcar el código como usado
        $updateCodigo = "UPDATE estado_solicitud 
                         SET usado = 1, fecha_respuesta = NOW(), 
                             observaciones = 'Código utilizado para cambio exitoso'
                         WHERE email = ? AND codigo = ?";
        $stmt3 = $conex->prepare($updateCodigo);
        $stmt3->bind_param("ss", $email, $codigo);
        $stmt3->execute();

        echo "<script>alert('✅ Contraseña actualizada con éxito.'); window.location='recuperar.php';</script>";
    } else {
        echo "<script>alert('❌ Código inválido o no aprobado.'); window.location='recuperar.php';</script>";
    }
} else {
    echo "<script>alert('⚠️ Acceso incorrecto.'); window.location='recuperar.php';</script>";
}
?>
