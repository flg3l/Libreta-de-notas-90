<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link href="http://localhost/pag77/registro/style.css?v=3" rel="stylesheet" type="text/css">
</head>
<body> 
    <?php include("registrar.php"); ?>  
   <form method="post">
      
    <h2>Hola</h2>
        <p>Inicia tu registro</p>

        <div class="input-wrapper">
            <input type="text" name="name" placeholder="Nombre">
            <img class="input-icon" src="http://localhost/pag77/imagenes/name.svg" alt="">
        </div>

        <div class="input-wrapper">
            <input type="email" name="email" placeholder="Email">
            <img class="input-icon" src="http://localhost/pag77/imagenes/email.svg" alt="">
        </div>

        <div class="input-wrapper">
            <input type="text" name="direction" placeholder="Dirección">
            <img class="input-icon" src="http://localhost/pag77/imagenes/direction.svg" alt="">
        </div>

        <div class="input-wrapper">
            <input type="tel" name="phone" placeholder="Teléfono">
            <img class="input-icon" src="http://localhost/pag77/imagenes/phone.svg" alt="">
        </div>

        <div class="input-wrapper">
            <input type="password" name="password" placeholder="Contraseña">
            <img class="input-icon" src="http://localhost/pag77/imagenes/password.svg" alt="">
        </div>

        <input class="btn" type="submit" name="register" value="Enviar">
        <p>¿Ya tienes cuenta? <a href="http://localhost/pag77/login.html">Inicia sesión</a></p>
    </form>
     <!--TABLA
     CREATE TABLE `datos` (
  `id` int(20) NOT NULL,
  `nombre` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `direccion` varchar(50) NOT NULL,
  `telefono` int(9) NOT NULL,
  `contraseña` varchar(20) NOT NULL,
  `fecha` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
  -->
</body>
   </form>
</body>
</html>
