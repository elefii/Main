<?php
header('Content-Type: text/html; charset=UTF-8');
date_default_timezone_set('Europe/Madrid');

// FECHAS
$ahora = new DateTime();
$enUnaSemana = (clone $ahora)->modify('+1 week');

// FORMATO ISO (YYYY-MM-DD)
$isoHoy = $ahora->format('Y-m-d');
$isoSemana = $enUnaSemana->format('Y-m-d');

// Arrays manuales para español
$dias = ["domingo","lunes","martes","miércoles","jueves","viernes","sábado"];
$meses = ["enero","febrero","marzo","abril","mayo","junio","julio","agosto","septiembre","octubre","noviembre","diciembre"];

// Función para formato largo
function formatoEspañol($fecha, $dias, $meses) {
    $diaSemana = $dias[$fecha->format('w')];
    $dia = $fecha->format('d');
    $mes = $meses[$fecha->format('n') - 1];
    $anio = $fecha->format('Y');
    $hora = $fecha->format('H:i');

    return "$diaSemana, $dia de $mes de $anio. A las $hora";
}

$largoHoy = formatoEspañol($ahora, $dias, $meses);
$largoSemana = formatoEspañol($enUnaSemana, $dias, $meses);
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Fechas en PHP</title>
</head>
<body>

<h2>Formato ISO (YYYY-MM-DD)</h2>
<ul>
  <li>Hoy: <strong><?= $isoHoy ?></strong></li>
  <li>Dentro de una semana: <strong><?= $isoSemana ?></strong></li>
</ul>

<h2>Formato en español</h2>
<ul>
  <li>Hoy: <strong><?= $largoHoy ?></strong></li>
  <li>Dentro de una semana: <strong><?= $largoSemana ?></strong></li>
</ul>

</body>
</html>

