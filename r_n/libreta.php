<?php // libreta.php ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Libreta de Notas</title>
  <link rel="stylesheet" href="http://localhost/pag77/r_n/registro_cursos.css?=v3">
</head>
<body>

<main class="wrap">
  <header class="top">
    <h1>Libreta de Notas</h1>
    <img class="logo" src="http://localhost/pag77/imagenes/une.jpg" alt="logo">
  </header>

  <div class="form">
    <label class="row">
      <span>Código de alumno</span>
      <input type="text" id="codigo" placeholder="Ej: 202111828" autocomplete="off">
      <button class="btn primary" id="btnBuscar">Buscar</button>
    </label>

    <div id="infoAlumno"></div>
    <div id="libretaContainer"></div>

    <div style="margin-top:14px;">
      <a class="btn" href="listar_notas.php">Ver todas las notas</a>
      <a class="btn" href="admin_login.php">Panel Admin</a>
    </div>

    <div id="mensaje" class="message" style="display:none;"></div>
  </div>
</main>

<script>
const btnBuscar = document.getElementById('btnBuscar');
const codigoInput = document.getElementById('codigo');
const container = document.getElementById('libretaContainer');
const infoAlumno = document.getElementById('infoAlumno');
const mensaje = document.getElementById('mensaje');

btnBuscar.addEventListener('click', buscarCursos);
codigoInput.addEventListener('keypress', e => { if (e.key === 'Enter') buscarCursos(); });

function buscarCursos() {
  const codigo = codigoInput.value.trim();
  container.innerHTML = '';
  infoAlumno.innerHTML = '';
  mostrarMensaje('');

  if (!codigo) return mostrarMensaje('Ingrese un código válido.', true);

  fetch('buscar_cursos.php?codigo=' + encodeURIComponent(codigo))
    .then(r => r.json())
    .then(resp => {
      if (!resp.ok) return mostrarMensaje(resp.error, true);

      infoAlumno.innerHTML = `<strong>Alumno:</strong> ${resp.nombre}`;
      construirLibreta(resp);
    })
    .catch(() => mostrarMensaje('Error de comunicación con el servidor.', true));
}

function mostrarMensaje(text, show=true) {
  if (!show) { mensaje.style.display = 'none'; mensaje.textContent = ''; return; }
  mensaje.style.display = 'block';
  mensaje.textContent = text;
}

function construirLibreta(resp) {
  const cursos = resp.cursos;

  if (!cursos.length) {
    container.innerHTML = '<p>No tiene cursos registrados.</p>';
    return;
  }

  let html = `<form id="frmLibreta">
  <table class="libreta">
  <tr>
    <th>Curso</th><th>Docente</th>
    <th>N1</th><th>N2</th><th>N3</th><th>Prom T1</th>
    <th>N4</th><th>N5</th><th>N6</th><th>Prom T2</th>
    <th>N7</th><th>N8</th><th>N9</th><th>Prom T3</th>
    <th>Prom Final</th>
  </tr>`;

  cursos.forEach((c, idx) => {

    let notas = [];
    for (let i = 1; i <= 9; i++) notas.push(c["nota"+i] ?? '');

    html += `<tr>
      <td>${escapeHtml(c.curso)}</td>
      <td>${escapeHtml(c.docente)}</td>`;

    for (let i = 0; i < 9; i++) {
      html += `
      <td>
        <input class="note-input" type="number" min="0" max="20" step="0.01"
        name="nota${i+1}_${idx}" value="${notas[i]}"
        oninput="recalcular(${idx})">
      </td>`;
      
      if ((i+1) % 3 === 0) {
        html += `<td><input readonly name="prom${(i+1)/3}_${idx}" style="width:70px;text-align:center"></td>`;
      }
    }

    html += `<td>
      <input readonly name="promf_${idx}" style="width:70px;text-align:center">
      <input type="hidden" name="curso_${idx}" value="${escapeHtml(c.curso)}">
    </td></tr>`;
  });

  html += `</table>

  <input type="hidden" name="codigo" value="${resp.codigo}">

  <div style="margin-top:10px;">
    <button type="button" class="btn primary" onclick="guardarNotas()">Guardar Notas</button>
    <button type="button" class="btn" onclick="resetForm()">Limpiar</button>
  </div>
  </form>`;

  container.innerHTML = html;
  cursos.forEach((c, idx) => recalcular(idx));
}

function escapeHtml(s) {
  if (s === null || s === undefined) return '';
  return String(s).replace(/[&<>"'`=\/]/g, c => (
    {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;','/':'&#47;','`':'&#96;','=':'&#61;'}[c]
  ));
}

function recalcular(i) {
  const f = document.getElementById("frmLibreta");

  function promedio(inicio) {
    let arr = [];
    for (let j = inicio; j < inicio + 3; j++) {
      let v = parseFloat(f[`nota${j}_${i}`].value);
      if (!isNaN(v)) arr.push(v);
    }
    if (!arr.length) return '';
    if (arr.some(v => v < 0 || v > 20)) return 'ERR';
    return (arr.reduce((a,b)=>a+b,0) / arr.length).toFixed(2);
  }

  const p1 = promedio(1);
  const p2 = promedio(4);
  const p3 = promedio(7);

  f[`prom1_${i}`].value = p1;
  f[`prom2_${i}`].value = p2;
  f[`prom3_${i}`].value = p3;

  let finals = [p1,p2,p3].map(Number).filter(v => !isNaN(v));
  f[`promf_${i}`].value = finals.length
    ? (finals.reduce((a,b)=>a+b,0)/finals.length).toFixed(2)
    : '';
}

function resetForm() {
  const f = document.getElementById('frmLibreta');
  if (!f) return;
  f.reset();

  const filas = f.querySelectorAll('tr');
  filas.forEach((tr, idx) => {
    if (idx > 0) recalcular(idx-1);
  });
}

function guardarNotas() {
  const f = document.getElementById('frmLibreta');
  if (!f) return mostrarMensaje('No hay datos para guardar.', true);

  const formData = new FormData(f);

  for (const [key, val] of formData.entries()) {
    if (/^nota\d+_\d+$/.test(key)) {
      if (val === '') continue;
      const num = parseFloat(val);
      if (isNaN(num) || num < 0 || num > 20) {
        mostrarMensaje('Una nota debe estar entre 0 y 20.', true);
        return;
      }
    }
  }

  fetch('guardar_notas.php', { method:'POST', body: formData })
    .then(r => r.json())
    .then(resp => {
      if (resp.ok) {
        mostrarMensaje('Notas guardadas correctamente.', true);
      } else {
        mostrarMensaje('Error: ' + (resp.error || 'no especificado'), true);
      }
    })
    .catch(() => mostrarMensaje('Error al comunicarse con el servidor.', true));
}
</script>

</body>
</html>
