<?php
require __DIR__ . '/vendor/autoload.php';
use Mpdf\Mpdf;

/* =========================
   FUNCIÓN PROMEDIO → LETRA
   ========================= */
function promedioLetra($p) {
    if ($p <= 10.5) return "C";
    if ($p <= 12.5) return "B";
    if ($p <= 17.4) return "A";
    return "AD";
}

/* =========================
   RECIBIR DATOS
   ========================= */
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!$data || !is_array($data)) {
    die("Datos inválidos");
}

/* =========================
   AGRUPAR POR ALUMNO
   ========================= */
$alumnos = [];

foreach ($data as $r) {
    $cod = $r['codigo_alumno'];

    if (!isset($alumnos[$cod])) {
        $alumnos[$cod] = [
            'codigo' => $cod,
            'nombre' => $r['nombre_alumno'],
            'grado'   => $r['grado'],
            'seccion' => $r['seccion'],
            'cursos' => []
        ];
    }

    $alumnos[$cod]['cursos'][] = $r;
}

/* =========================
   CREAR PDF
   ========================= */
$mpdf = new Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'margin_left' => 10,
    'margin_right' => 10,
    'margin_top' => 10,
    'margin_bottom' => 15
]);

/* =========================
   ESTILOS
   ========================= */
$html = "
<style>
body { font-family: Arial, sans-serif; font-size: 10px; }

.header {
    width:100%;
    border-bottom:3px solid #0b5394;
    margin-bottom:8px;
}
.logo { width:70px; }
.titulo { text-align:center; }
.titulo h2 { margin:0; color:#0b5394; }
.titulo div { font-size:11px; }

.info, .libreta, .firmas {
    width:100%;
    border-collapse: collapse;
    margin-bottom:10px;
}

.info td {
    border:1px solid #000;
    padding:4px;
}

.libreta th {
    background:#0b5394;
    color:#fff;
    border:1px solid #000;
    padding:5px;
    font-size:10px;
}

.libreta td {
    border:1px solid #000;
    padding:5px;
    text-align:center;
}

.curso {
    text-align:left;
}

.final {
    background:#d9ead3;
    font-weight:bold;
}

.firmas td {
    padding-top:30px;
    text-align:center;
}

.linea {
    border-top:1px solid #000;
    width:80%;
    margin:0 auto 5px;
}
    .t1 { background:#d9e8f5; }
.t2 { background:#fff2cc; }
.t3 { background:#e2f0d9; }
.final { background:#b6d7a8; font-weight:bold; }

.nota {
    font-size:9px;
}
.logo {
    width: 70px;
    height: 70px;
    object-fit: contain;
}

.firma-img {
    width: 120px;
    height: 60px;
    object-fit: contain;
}
</style>
";

/* =========================
   CONTENIDO POR ALUMNO
   ========================= */
foreach ($alumnos as $a) {

    $html .= "
    <table class='header'>
    <tr>
        <td width='15%'><div><img src='http://localhost/pag77/imagenes/une.jpg' class='logo'></td>
        </div>
        <td class='titulo'>
            <h2>UNIVERSIDAD NACIONAL DE EDUCACIÓN</h2>
            <div>Libreta de Evaluación – Año 2025</div>
        </td>
        <td width='15%' style='text-align:right'></td>
    </tr>
    </table>

    <table class='info'>
    <tr>
        <td><b>Alumno:</b> {$a['nombre']}</td>
        <td><b>Código:</b> {$a['codigo']}</td>
        <td><b>Grado:</b> {$a['grado']}</td>
        <td><b>Sección:</b> {$a['seccion']}</td>
    </tr>
    </table>

   <table class='libreta'>
<tr>
    <th rowspan='2'>Curso</th>
    <th colspan='3'>T1</th>
    <th rowspan='2'>Prom</th>
    <th rowspan='2'>Logro</th>

    <th colspan='3'>T2</th>
    <th rowspan='2'>Prom</th>
    <th rowspan='2'>Logro</th>

    <th colspan='3'>T3</th>
    <th rowspan='2'>Prom</th>
    <th rowspan='2'>Logro</th>

    <th rowspan='2'>Final</th>
    <th rowspan='2'>Logro</th>
</tr>
<tr>
    <th>N1</th><th>N2</th><th>N3</th>
    <th>N4</th><th>N5</th><th>N6</th>
    <th>N7</th><th>N8</th><th>N9</th>
</tr>

    ";

   foreach ($a['cursos'] as $c) {
    $html .= "
    <tr>
        <td class='curso'>{$c['curso']}</td>

        <td class='nota t1'>{$c['nota1']}</td>
        <td class='nota t1'>{$c['nota2']}</td>
        <td class='nota t1'>{$c['nota3']}</td>
        <td class='t1'>{$c['prom1']}</td>
        <td class='t1'>".promedioLetra($c['prom1'])."</td>

        <td class='nota t2'>{$c['nota4']}</td>
        <td class='nota t2'>{$c['nota5']}</td>
        <td class='nota t2'>{$c['nota6']}</td>
        <td class='t2'>{$c['prom2']}</td>
        <td class='t2'>".promedioLetra($c['prom2'])."</td>

        <td class='nota t3'>{$c['nota7']}</td>
        <td class='nota t3'>{$c['nota8']}</td>
        <td class='nota t3'>{$c['nota9']}</td>
        <td class='t3'>{$c['prom3']}</td>
        <td class='t3'>".promedioLetra($c['prom3'])."</td>

        <td class='final'>{$c['prom_final']}</td>
        <td class='final'>".promedioLetra($c['prom_final'])."</td>
    </tr>
    ";
}


    $html .= "
    </table>

   <table class='firmas'>
<tr>
    <td>
    <div>
        <img src='http://localhost/pag77/imagenes/firma_tutor.png' class='firma-img'><br>
    </div>
        ___________________________<br>
        Docente Tutor
    </td>
    <td>
    <div>
        <img src='http://localhost/pag77/imagenes/firma_director.png' class='firma-img'><br>
        </div>
        ___________________________<br>
        Director
    </td>
</tr>
</table>


    <pagebreak />
    ";
}

/* =========================
   SALIDA
   ========================= */
$mpdf->WriteHTML($html);
$mpdf->Output('libreta_escolar_2025.pdf', 'D');
exit;
