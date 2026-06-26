<?php
// listar_notas.php
require 'conexion.php';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Lista de Notas</title>

  <!-- CSS -->
  <link rel="stylesheet" href="http://localhost/pag77/r_n/registro_cursos.css?v3">

  <!-- FontAwesome -->
  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
<main class="wrap">
  <header class="top">
    <h1>Notas guardadas</h1>
  </header>

  <div>
    <label class="row">
      <span>Buscar por código</span>
      <input type="text" id="codigoSearch" placeholder="202111828">
      <button class="btn" onclick="buscar()">Buscar</button>
      <button class="btn" onclick="location.href='listar_notas.php'">Mostrar todo</button>
    </label>

    <div id="tableArea"></div>
  </div>
</main>

<script>
// =============================
// CONVERTIR PROMEDIO A LETRA
// =============================
function promedioLetra(prom) {
  prom = parseFloat(prom);
  if (isNaN(prom)) return '';

  if (prom <= 10.5) return 'C';
  if (prom <= 12.5) return 'B';
  if (prom <= 17.4) return 'A';
  return 'AD';
}

// =============================
// VARIABLE GLOBAL
// =============================
let datosFiltrados = [];

// =============================
// BUSCAR POR CÓDIGO
// =============================
function buscar() {
  const codigo = document.getElementById('codigoSearch').value.trim();

  fetch('api_listar_notas.php?codigo=' + encodeURIComponent(codigo))
    .then(r => r.json())
    .then(resp => {
      if (!resp.ok) {
        datosFiltrados = [];
        document.getElementById('tableArea').innerHTML = '<p>No hay resultados.</p>';
        return;
      }

      datosFiltrados = resp.data;
      renderTable(resp.data);
    });
}

// =============================
// RENDER TABLA
// =============================
function renderTable(rows) {
  if (!rows.length) {
    document.getElementById('tableArea').innerHTML = '<p>No hay registros.</p>';
    return;
  }

  let html = `
  <table class="libreta">
    <tr>
      <th>Código</th>
      <th>Alumno</th>
      <th>Curso</th>
      <th>Docente</th>

      <th>N1</th><th>N2</th><th>N3</th><th>Prom T1</th>
      <th>N4</th><th>N5</th><th>N6</th><th>Prom T2</th>
      <th>N7</th><th>N8</th><th>N9</th><th>Prom T3</th>

      <th>Prom Final</th>
    </tr>`;

  rows.forEach(r => {
    html += `
    <tr>
      <td>${r.codigo_alumno}</td>
      <td>${r.nombre_alumno}</td>
      <td>${r.curso}</td>
      <td>${r.docente}</td>

      <td>${r.nota1 ?? ''}</td>
      <td>${r.nota2 ?? ''}</td>
      <td>${r.nota3 ?? ''}</td>
      <td>${promedioLetra(r.prom1)}</td>

      <td>${r.nota4 ?? ''}</td>
      <td>${r.nota5 ?? ''}</td>
      <td>${r.nota6 ?? ''}</td>
      <td>${promedioLetra(r.prom2)}</td>

      <td>${r.nota7 ?? ''}</td>
      <td>${r.nota8 ?? ''}</td>
      <td>${r.nota9 ?? ''}</td>
      <td>${promedioLetra(r.prom3)}</td>

      <td><strong>${promedioLetra(r.prom_final)}</strong></td>
    </tr>`;
  });

  html += `
  </table>

  <div class="acciones-generales" style="margin-top:15px; display:flex; gap:10px;">
    <button class="btn" onclick="editarGeneral()">
      <i class="fa-solid fa-pen"></i> Editar
    </button>

    <button class="btn" onclick="exportarCSVGeneral()">
      <i class="fa-solid fa-file-csv"></i> CSV
    </button>

    <button class="btn" onclick="exportarPDFGeneral()">
      <i class="fa-solid fa-file-pdf"></i> PDF
    </button>
  </div>`;

  document.getElementById('tableArea').innerHTML = html;
}

// =============================
// EXPORTAR CSV
// =============================
function exportarCSVGeneral() {
  fetch('exportar_csv_general.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify(datosFiltrados)
  })
  .then(r => r.blob())
  .then(blob => {
    const url = URL.createObjectURL(blob);
    window.open(url, '_blank');
  });
}

// =============================
// EXPORTAR PDF
// =============================
function exportarPDFGeneral() {
  fetch('exportar_pdf_general.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify(datosFiltrados)
  })
  .then(r => r.blob())
  .then(blob => {
    const url = URL.createObjectURL(blob);
    window.open(url, '_blank');
  });
}

// =============================
// EDITAR
// =============================
function editarGeneral() {
  localStorage.setItem('datosEditar', JSON.stringify(datosFiltrados));
  location.href = 'editar_notas_general.php';
}

// =============================
// CARGA INICIAL
// =============================
document.addEventListener('DOMContentLoaded', () => {
  const url = new URL(location.href);
  const codigo = url.searchParams.get('codigo');

  if (codigo) {
    document.getElementById('codigoSearch').value = codigo;
    buscar();
  } else {
    fetch('api_listar_notas.php')
      .then(r => r.json())
      .then(resp => {
        if (resp.ok) {
          datosFiltrados = resp.data;
          renderTable(resp.data);
        } else {
          document.getElementById('tableArea').innerHTML = '<p>No hay registros.</p>';
        }
      });
  }
});
</script>

</body>
</html>
