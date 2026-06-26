<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Consulta de Alumno</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- puedes usar el mismo CSS o ninguno -->
<link rel="stylesheet" href="http://localhost/pag77/estilos.css?=v2">
</head>

<body>

<div class="container">

    <!-- BUSCADOR -->
    <div>
        <input type="text" id="codigo" placeholder="Código de alumno">
        <button onclick="buscarAlumno()">Buscar</button>
    </div>

    <!-- PANEL -->
    <div class="panel" id="panel">
        <em>Ingrese el código del alumno para consultar.</em>
    </div>

    <!-- BOTÓN ADMIN -->
    <div style="margin-top:20px;">
        <button class="menu-btn" onclick="irAdmin()">
            🔐 Modo Administrador
        </button>
    </div>
     <!-- BOTÓN LIBRETA -->
    <button onclick="imprimirPDF()">
    🖨️ Imprimir libreta
    </button>

</div>

<script>
function irAdmin(){
    window.location.href = "admin_login.html";
}

/* 🔍 MISMO BUSCADOR DEL ADMIN */
function buscarAlumno(){
    const codigo = document.getElementById("codigo").value.trim();
    const panel = document.getElementById("panel");

    panel.innerHTML = '';

    if(!codigo){
        panel.innerHTML = '<div class="mensaje">Ingrese un código válido.</div>';
        return;
    }

   fetch('../r_n/buscar_cursos.php?codigo=' + encodeURIComponent(codigo))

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


function imprimirPDF() {

    // EJEMPLO de datos (esto DEBE venir de tu sistema)
    const datos = [
        {
            codigo_alumno: "A001",
            nombre_alumno: "Juan Pérez",
            grado: "5°",
            seccion: "A",
            curso: "Matemática",
            nota1: 12, nota2: 13, nota3: 14,
            prom1: 13,
            nota4: 14, nota5: 15, nota6: 16,
            prom2: 15,
            nota7: 16, nota8: 17, nota9: 18,
            prom3: 17,
            prom_final: 15
        }
    ];

    fetch("../r_n/exportar_pdf_general.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(datos)
    })
    .then(response => response.blob())
    .then(blob => {
        const url = URL.createObjectURL(blob);
        window.open(url, "_blank"); // abre / descarga el PDF
    })
    .catch(error => {
        alert("Error al generar el PDF");
        console.error(error);
    });
}

</script>

</body>
</html>
