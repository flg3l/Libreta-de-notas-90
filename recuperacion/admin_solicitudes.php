<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $codigo = trim($_POST['codigo']);
    $nuevaPass = trim($_POST['nuevaPass']);

    if (empty($email) || empty($codigo) || empty($nuevaPass)) {
        echo "<script>alert('Faltan datos para continuar.'); window.history.back();</script>";
        exit;
    }

    // Buscar la solicitud aprobada y no usada
    $query = "SELECT * FROM estado_solicitud 
              WHERE email = ? AND codigo = ? AND estado = 'aprobado' AND usado = 0";
    $stmt = $conex->prepare($query);
    $stmt->bind_param("ss", $email, $codigo);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        // Actualizar contraseña en la tabla datos
        $updatePass = $conex->prepare("UPDATE datos SET contraseña = ? WHERE email = ?");
        $updatePass->bind_param("ss", $nuevaPass, $email);

        if ($updatePass->execute()) {
            // Marcar la solicitud como usada
            $updateEstado = $conex->prepare("UPDATE estado_solicitud 
                                            SET usado = 1, 
                                                observaciones = CONCAT(IFNULL(observaciones,''), ' | Código validado y contraseña actualizada.'),
                                                fecha_respuesta = NOW() 
                                            WHERE email = ? AND codigo = ?");
            $updateEstado->bind_param("ss", $email, $codigo);
            $updateEstado->execute();

            echo "<script>alert('✅ Contraseña actualizada correctamente.'); window.location='recuperar.php';</script>";
        } else {
            echo "<script>alert('Error al actualizar la contraseña.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('El código no es válido o ya fue usado.'); window.history.back();</script>";
    }
} else {
    header("Location: recuperar.php");
    exit;
}
?>
