<?php
session_start();

if (!isset($_SESSION["email"])) {
    header("location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Menú Principal</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="http://localhost/pag77/estilos.css?=v2">
</head>
<body>

<div class="container">

    <!-- BUSCADOR -->
    <div>
        <input type="text" id="codigo" placeholder="Código o DNI de alumno">
        <button onclick="buscarAlumno()">Buscar Alumno</button>
    </div>

    <!-- PANEL CENTRAL -->
    <div class="panel" id="panel">
        <em>Ingrese un código de alumno para ver su información.</em>
    </div>

    <!-- BOTONES -->
    <div class="btn-grid">

        <button class="menu-btn" onclick="abrir('r_a/registro_alumnos.html')">
            Registro de Alumnos
        </button>

        <button class="menu-btn" onclick="abrir('r_c/registro_cursos.html')">
            Registro de Cursos
        </button>

        <button class="menu-btn" onclick="abrir('recuperacion/panel_admin.php')">
            Solicitudes
        </button>

        <button class="menu-btn" onclick="abrir('r_n/editar_notas_general.php')">
            Edición de Notas
        </button>

        <button class="menu-btn" onclick="abrir('r_n/libreta.php')">
            Registro de Notas
        </button>

        <button class="menu-btn danger" onclick="cerrarSesion()">
            Cerrar Sesión
        </button>

    </div>

    <h3><?php echo $_SESSION["email"]; ?></h3>
</div>

<script>
function abrir(pagina){
    window.location.href = pagina;
}

function cerrarSesion(){
    alert("Sesión cerrada");
    window.location.href = "login.html";
}

/* 🔍 BUSCADOR */
function buscarAlumno(){
    const codigo = document.getElementById("codigo").value.trim();
    const panel = document.getElementById("panel");

    panel.innerHTML = '';

    if(!codigo){
        panel.innerHTML = '<div class="mensaje">Ingrese un código válido.</div>';
        return;
    }

    fetch('r_n/buscar_cursos.php?codigo=' + encodeURIComponent(codigo))
    .then(r => r.json())
    .then(resp => {

        if(!resp.ok){
            panel.innerHTML = `<div class="mensaje">${resp.error}</div>`;
            return;
        }

        let html = `
            <h3>Alumno</h3>
            <p><strong>Nombre:</strong> ${resp.nombre}</p>
            <p><strong>Grado:</strong> ${resp.grado}</p>
            <p><strong>Sección:</strong> ${resp.seccion}</p>

            <h3>Cursos</h3>
            <table>
                <tr>
                    <th>Curso</th>
                    <th>Docente</th>
                </tr>
        `;

        resp.cursos.forEach(c => {
            html += `
                <tr>
                    <td>${c.curso}</td>
                    <td>${c.docente}</td>
                </tr>
            `;
        });

        html += `</table>`;
        panel.innerHTML = html;
    })
    .catch(() => {
        panel.innerHTML = '<div class="mensaje">Error de conexión.</div>';
    });
}
</script>

</body>
</html>
