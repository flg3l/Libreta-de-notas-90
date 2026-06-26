<?php
// editar_notas_general.php
// Esta página no necesita conexión directa a BD: usa la lista guardada en localStorage (desde listar_notas.php)
// o, si no existe, consulta api_listar_notas.php?codigo=... para obtener los datos.
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Editar Notas - Edición Masiva</title>

  <!-- Tu CSS -->
  <link rel="stylesheet" href="http://localhost/pag77/r_n/registro_cursos.css?v3">

  <!-- FontAwesome -->
  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    /* Estilos mínimos para la tabla editable */
    .wrap { max-width:1200px; margin:20px auto; padding:10px; }
    table.editar { width:100%; border-collapse:collapse; font-size:13px; }
    table.editar th, table.editar td {
      border:1px solid #ddd; padding:6px; text-align:center;
    }
    table.editar th { background:#f5f5f5; }
    input.nota {
      width:80px; padding:4px; text-align:center;
      border:1px solid #cfcfcf; border-radius:4px;
    }
    .acciones { margin-top:12px; display:flex; gap:10px; align-items:center; }
    .mensaje { margin-top:12px; padding:8px; border-radius:6px; display:none; }
    .mensaje.ok { background:#e6ffed; color:#064; border:1px solid #9fe6b5; }
    .mensaje.err { background:#ffecec; color:#900; border:1px solid #f1a3a3; }
    .small { font-size:12px; color:#666; }
    .sticky-top { position:sticky; top:0; background:#fff; padding:10px 0; z-index:5; }
    .tbl-scroll { max-height:520px; overflow:auto; border:1px solid #eee; padding:6px; }
    .btn { padding:8px 12px; border-radius:6px; border:none; cursor:pointer; background:#1976d2; color:#fff; }
    .btn.secondary { background:#6c757d; }
    .btn.danger { background:#c62828; }
  </style>
</head>
<body>
  <main class="wrap">
    <header class="top sticky-top">
      <h2>Editar Notas — Edición Masiva</h2>
      <div class="small">Edita las notas y presiona <strong>Guardar todos</strong>. Validado 0–20.</div>
    </header>

    <div id="content">
      <div style="margin:8px 0;">
        <label><strong>Código del alumno (igual para todas las filas):</strong>
          <input type="text" id="codigo_input" style="width:180px; padding:6px; margin-left:8px;">
        </label>
      </div>

      <div id="tableContainer" class="tbl-scroll"></div>

      <div class="acciones">
        <button class="btn" id="saveBtn"><i class="fa-solid fa-floppy-disk"></i> Guardar todos</button>
        <button class="btn secondary" id="cancelBtn"><i class="fa-solid fa-arrow-left"></i> Volver</button>
        <button class="btn danger" id="clearLocalBtn" title="Eliminar datos guardados en localStorage"><i class="fa-solid fa-trash"></i> Limpiar local</button>

        <div id="status" style="margin-left:20px; flex:1">
          <span class="small">Filas: <span id="countRows">0</span></span>
        </div>
      </div>

      <div id="msg" class="mensaje"></div>
    </div>
  </main>

<script>
// -----------------------------
// editar_notas_general.js
// -----------------------------

// Variables
let datos = []; // array de objetos (cada objeto = una fila/curso)
const container = document.getElementById('tableContainer');
const msgBox = document.getElementById('msg');
const countRows = document.getElementById('countRows');
const codigoInput = document.getElementById('codigo_input');

// Cargar datos: primero intentar desde localStorage (listar_notas.php puso datosEditar),
// si no está, intentar usar ?codigo=... y llamar a api_listar_notas.php
function cargarDatosIniciales() {
  const local = localStorage.getItem('datosEditar');
  if (local) {
    try {
      datos = JSON.parse(local);
      if (!Array.isArray(datos)) datos = [];
      inicializar();
      return;
    } catch (e) {
      console.error('Error parseando localStorage datosEditar', e);
    }
  }

  // Si no hay localStorage, intentar URL ?codigo=
  const url = new URL(location.href);
  const codigo = url.searchParams.get('codigo');
  if (codigo) {
    fetch('api_listar_notas.php?codigo=' + encodeURIComponent(codigo))
      .then(r => r.json())
      .then(resp => {
        if (!resp.ok) {
          showError('No se obtuvieron datos para el código: ' + codigo);
          return;
        }
        datos = resp.data;
        inicializar();
      })
      .catch(err => showError('Error al obtener datos: ' + err.message));
  } else {
    showError('No hay datos para editar. Abra "listar_notas.php" y presione Editar desde allí, o cargue ?codigo=...');
  }
}

// Renderizar tabla con inputs. Los names deben coincidir con guardar_notas.php:
// curso_0, nota1_0 ... nota9_0, curso_1, ...
function inicializar() {
  if (!datos.length) {
    showError('No hay registros para editar.');
    return;
  }

  // Poner codigo por defecto (si existe en primer registro)
  if (datos[0].codigo_alumno) codigoInput.value = datos[0].codigo_alumno;

  countRows.textContent = datos.length;

  let html = `<form id="formEditar">`;
  html += `<table class="editar"><thead>
    <tr>
      <th>#</th>
      <th>Curso</th>
      <th>N1</th><th>N2</th><th>N3</th><th>Prom T1</th>
      <th>N4</th><th>N5</th><th>N6</th><th>Prom T2</th>
      <th>N7</th><th>N8</th><th>N9</th><th>Prom T3</th>
      <th>Prom Final (auto)</th>
    </tr></thead><tbody>`;

  datos.forEach((r, idx) => {
    // Si no viene campo 'curso' en data usar r.curso o vacío
    const curso = (r.curso ?? r.curso) || '';
    html += `<tr>
      <td style="width:40px;">${idx+1}</td>

      <td style="text-align:left;">
        <input type="text" name="curso_${idx}" value="${escapeHtml(curso)}" style="width:200px; padding:4px;">
      </td>

      ${renderNotaInputs(r, idx)}

      <td><strong id="prom_final_${idx}">${formatNumber(r.prom_final)}</strong></td>
    </tr>`;
  });

  html += `</tbody></table>`;

  // hidden codigo y submit
  html += `<input type="hidden" name="codigo" id="codigo_hidden">`;
  html += `</form>`;

  container.innerHTML = html;

  // actualizar valores visibles y listeners
  attachListeners();
  updateCodigoHidden();
  recalcAllProms();
}

// helper: render inputs nota1..nota9 y prom placeholders
function renderNotaInputs(r, idx) {
  let s = '';
  for (let n = 1; n <= 9; n++) {
    const key = 'nota' + n;
    const val = (r[key] !== undefined && r[key] !== null) ? r[key] : '';
    s += `<td>
      <input class="nota" step="0.01" min="0" max="20" type="number" name="nota${n}_${idx}" value="${val}" data-idx="${idx}" data-n="${n}">
    </td>`;
    // add prom columns after 3,6,9 handled below
    if (n === 3) s += `<td><span id="prom1_${idx}">${formatNumber(r.prom1)}</span></td>`;
    if (n === 6) s += `<td><span id="prom2_${idx}">${formatNumber(r.prom2)}</span></td>`;
    if (n === 9) s += `<td><span id="prom3_${idx}">${formatNumber(r.prom3)}</span></td>`;
  }
  return s;
}

function attachListeners() {
  // inputs
  const inputs = container.querySelectorAll('input.nota, input[type="number"].nota, input[type="number"]');
  inputs.forEach(inp => {
    inp.addEventListener('input', (e) => {
      const el = e.target;
      // validar rango
      const v = el.value;
      if (v === '') {
        // allow blank
      } else if (isNaN(v) || Number(v) < 0 || Number(v) > 20) {
        el.style.borderColor = '#c62828';
      } else {
        el.style.borderColor = '#4caf50';
      }
      // recalcular promedios de la fila
      const idx = el.getAttribute('data-idx');
      if (idx !== null) recalcPromRow(Number(idx));
    });
  });

  // form submit
  const form = document.getElementById('formEditar');
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    enviarGuardar();
  });

  // botones
  document.getElementById('saveBtn').addEventListener('click', (e) => {
    e.preventDefault();
    document.getElementById('formEditar').dispatchEvent(new Event('submit'));
  });

  document.getElementById('cancelBtn').addEventListener('click', () => {
    // volver a listar
    window.location.href = 'listar_notas.php';
  });

  document.getElementById('clearLocalBtn').addEventListener('click', () => {
    localStorage.removeItem('datosEditar');
    showInfo('localStorage eliminado. Recarga la página o vuelva a listar.');
  });
}

// Recalcula prom1, prom2, prom3 y prom_final para TODAS las filas
function recalcAllProms() {
  const nRows = datos.length;
  for (let i = 0; i < nRows; i++) recalcPromRow(i);
}

// Recalcula promedios de la fila idx y actualiza DOM (no modifica server)
function recalcPromRow(idx) {
  // helper to get value or null
  function getVal(n) {
    const inp = container.querySelector(`[name="nota${n}_${idx}"]`);
    if (!inp) return null;
    const v = inp.value.trim();
    if (v === '') return null;
    const num = Number(v);
    if (isNaN(num)) return null;
    return num;
  }

  const prom = (a,b,c) => {
    const arr = [a,b,c].filter(x => x !== null);
    if (!arr.length) return null;
    return round2(arr.reduce((s,x)=>s+x,0)/arr.length);
  };

  const a1 = getVal(1), a2 = getVal(2), a3 = getVal(3);
  const p1 = prom(a1,a2,a3);
  const elp1 = document.getElementById(`prom1_${idx}`);
  if (elp1) elp1.textContent = formatNumber(p1);

  const a4 = getVal(4), a5 = getVal(5), a6 = getVal(6);
  const p2 = prom(a4,a5,a6);
  const elp2 = document.getElementById(`prom2_${idx}`);
  if (elp2) elp2.textContent = formatNumber(p2);

  const a7 = getVal(7), a8 = getVal(8), a9 = getVal(9);
  const p3 = prom(a7,a8,a9);
  const elp3 = document.getElementById(`prom3_${idx}`);
  if (elp3) elp3.textContent = formatNumber(p3);

  // prom final = average of available p1,p2,p3
  const finals = [p1,p2,p3].filter(x => x !== null);
  const pf = finals.length ? round2(finals.reduce((s,x)=>s+x,0)/finals.length) : null;
  const elpf = document.getElementById(`prom_final_${idx}`);
  if (elpf) elpf.textContent = formatNumber(pf);
}

// Enviar datos al guardar_notas.php en el formato que espera
function enviarGuardar() {
  // validar que haya filas
  if (!datos.length) { showError('No hay registros para guardar.'); return; }

  // validar codigo
  const codigo = codigoInput.value.trim();
  if (!codigo) { showError('Ingrese el código del alumno.'); codigoInput.focus(); return; }

  // validar notas (0-20)
  const inputs = container.querySelectorAll('input[name^="nota"]');
  for (const inp of inputs) {
    const v = inp.value.trim();
    if (v === '') continue;
    const num = Number(v);
    if (isNaN(num) || num < 0 || num > 20) {
      showError('Valores de notas deben estar entre 0 y 20. Revisa los campos.');
      inp.focus();
      return;
    }
  }

  // construir FormData exactamente como lo espera guardar_notas.php
  const formData = new FormData();
  formData.append('codigo', codigo);

  const nRows = datos.length;
  for (let i = 0; i < nRows; i++) {
    const cursoEl = container.querySelector(`[name="curso_${i}"]`);
    const cursoVal = cursoEl ? cursoEl.value.trim() : '';
    formData.append(`curso_${i}`, cursoVal);

    for (let n = 1; n <= 9; n++) {
      const name = `nota${n}_${i}`;
      const el = container.querySelector(`[name="${name}"]`);
      const val = el ? el.value.trim() : '';
      // enviar '' si vacío (guardar_notas usa NULLIF(?, '') para permitir NULL)
      formData.append(name, val === '' ? '' : val);
    }
  }

  // Enviar por POST (form-encoded)
  showInfo('Guardando, espere...');
  fetch('guardar_notas.php', {
    method: 'POST',
    body: formData
  })
  .then(r => r.json())
  .then(resp => {
    if (!resp.ok) {
      showError('Error al guardar: ' + (resp.error || 'Respuesta no OK'));
      return;
    }
    showSuccess('Guardado correctamente. Filas actualizadas: ' + (resp.updated ?? 0));
    // actualizar localStorage datosEditar (releer valores actuales)
    const nuevos = leerFilasActuales();
    localStorage.setItem('datosEditar', JSON.stringify(nuevos));
    // actualizar display de promedios
    recalcAllProms();
  })
  .catch(err => {
    showError('Error en la petición: ' + err.message);
  });
}

// lee las filas de la tabla y construye array similar a api_listar_notas.php
function leerFilasActuales() {
  const arr = [];
  const nRows = datos.length;
  for (let i = 0; i < nRows; i++) {
    const curso = (container.querySelector(`[name="curso_${i}"]`)?.value ?? '').trim();
    const obj = { curso, codigo_alumno: codigoInput.value.trim() };

    for (let n = 1; n <= 9; n++) {
      const v = container.querySelector(`[name="nota${n}_${i}"]`)?.value ?? '';
      obj['nota' + n] = v === '' ? null : parseFloat(v);
    }

    // recalcular prom1..prom3, prom_final (para mantener consistencia local)
    const p1 = averageNotNull(obj.nota1, obj.nota2, obj.nota3);
    const p2 = averageNotNull(obj.nota4, obj.nota5, obj.nota6);
    const p3 = averageNotNull(obj.nota7, obj.nota8, obj.nota9);
    const finals = [p1,p2,p3].filter(x => x !== null);
    const pf = finals.length ? round2(finals.reduce((s,x)=>s+x,0)/finals.length) : null;

    obj.prom1 = p1; obj.prom2 = p2; obj.prom3 = p3; obj.prom_final = pf;
    arr.push(obj);
  }
  return arr;
}

// utilities
function showError(text) { msgBox.className='mensaje err'; msgBox.style.display='block'; msgBox.textContent = text; }
function showSuccess(text) { msgBox.className='mensaje ok'; msgBox.style.display='block'; msgBox.textContent = text; }
function showInfo(text) { msgBox.className='mensaje'; msgBox.style.display='block'; msgBox.textContent = text; }
function formatNumber(v) { return (v === null || v === undefined || v === '') ? '' : Number(v).toFixed(2); }
function round2(x) { return Math.round((x + Number.EPSILON) * 100) / 100; }
function averageNotNull(a,b,c) {
  const arr = [a,b,c].filter(x => x !== null && x !== undefined);
  if (!arr.length) return null;
  return round2(arr.reduce((s,x)=>s+x,0)/arr.length);
}
function escapeHtml(str) {
  if (str === null || str === undefined) return '';
  return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// actualizar el campo hidden/codigo en el form
function updateCodigoHidden() {
  const hidden = document.getElementById('codigo_hidden');
  if (!hidden) return;
  hidden.value = codigoInput.value.trim();
}

// eventos codigo input
codigoInput.addEventListener('input', () => {
  updateCodigoHidden();
});

// Inicializar carga
cargarDatosIniciales();

</script>
</body>
</html>
