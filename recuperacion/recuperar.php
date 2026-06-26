<?php
include 'conexion.php';

$mostrarModal = false;
$emailRecuperacion = "";
$passNueva = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = trim($_POST['email']);
    $passActual = trim($_POST['passActual']);
    $passNueva = trim($_POST['passNueva']);
    $passConfirm = trim($_POST['passConfirm']);

    if (empty($email) || empty($passActual) || empty($passNueva) || empty($passConfirm)) {
        echo "<script>alert('Complete todos los campos.');</script>";
    } elseif ($passNueva !== $passConfirm) {
        echo "<script>alert('Las contraseñas nuevas no coinciden.');</script>";
    } else {
        $sql = "SELECT * FROM datos WHERE email = ?";
        $stmt = $conex->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $fila = $resultado->fetch_assoc();

            if ($fila['contraseña'] === $passActual) {
                // Verificar si ya hay una solicitud pendiente
                $verificar = $conex->prepare("SELECT * FROM estado_solicitud WHERE email=? AND estado='pendiente'");
                $verificar->bind_param("s", $email);
                $verificar->execute();
                $resVer = $verificar->get_result();

                if ($resVer->num_rows == 0) {
                    $insert = $conex->prepare("INSERT INTO estado_solicitud (email, estado) VALUES (?, 'pendiente')");
                    $insert->bind_param("s", $email);
                    if ($insert->execute()) {
                        $mostrarModal = true;
                        $emailRecuperacion = $email;
                    } else {
                        echo "<script>alert('Error al registrar solicitud.');</script>";
                    }
                } else {
                    echo "<script>alert('Ya existe una solicitud pendiente para este correo.');</script>";
                }
            } else {
                echo "<script>alert('La contraseña actual no es correcta.');</script>";
            }
        } else {
            echo "<script>alert('El correo no está registrado.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
 <!-- TABLA 
 CREATE TABLE `estado_solicitud` (
  `id` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `estado` enum('pendiente','aprobado','rechazado') DEFAULT 'pendiente',
  `codigo` varchar(10) DEFAULT NULL,
  `usado` tinyint(1) NOT NULL DEFAULT 0,
  `fecha_solicitud` datetime DEFAULT current_timestamp(),
  `fecha_respuesta` datetime DEFAULT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci; 
 -->
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Recuperar Contraseña</title>
  <link rel="stylesheet" type="text/css" href="estilo.css">
</head>
<body>

  <div class="container">
    <h2>Recuperar Contraseña</h2>
    <form method="POST">
      <input type="email" name="email" placeholder="Correo electrónico" required><br>
      <input type="password" name="passActual" placeholder="Contraseña actual" required><br>
      <input type="password" name="passNueva" placeholder="Nueva contraseña" required><br>
      <input type="password" name="passConfirm" placeholder="Confirmar contraseña" required><br>
      <button type="submit">Enviar solicitud</button>
    </form>
  </div>

  <!-- Modal para ingresar código -->
<div id="modalCodigo" class="hidden">
  <div class="content">
    <h3>Ingrese el código aprobado</h3>
    <input type="text" id="codigo" maxlength="6" placeholder="Ej: A1B2C3">
    <br><br>
    <button id="btnConfirmarCodigo">Confirmar</button>
  </div>
</div>


  <script>
  <?php if ($mostrarModal): ?>
  document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('modalCodigo');
    modal.classList.remove('hidden');
    window.emailRecuperacion = "<?php echo $emailRecuperacion; ?>";
    window.passNueva = "<?php echo $passNueva; ?>"; // ✅ guardamos la nueva contraseña
    alert('Solicitud enviada. Espere aprobación del administrador.');
  });
  <?php endif; ?>

  document.getElementById('btnConfirmarCodigo').addEventListener('click', function() {
    const codigo = document.getElementById('codigo').value.trim();
    if (codigo.length !== 6) {
      alert('El código debe tener 6 caracteres.');
      return;
    }

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'confirmar_codigo.php';

    const inputEmail = document.createElement('input');
    inputEmail.type = 'hidden';
    inputEmail.name = 'email';
    inputEmail.value = window.emailRecuperacion;

    const inputCodigo = document.createElement('input');
    inputCodigo.type = 'hidden';
    inputCodigo.name = 'codigo';
    inputCodigo.value = codigo;

    const inputPass = document.createElement('input');
    inputPass.type = 'hidden';
    inputPass.name = 'nuevaPass';
    inputPass.value = window.passNueva; // ✅ ahora se envía correctamente

    form.appendChild(inputEmail);
    form.appendChild(inputCodigo);
    form.appendChild(inputPass);

    document.body.appendChild(form);
    form.submit();
  });
  </script>

</body>
</html>
