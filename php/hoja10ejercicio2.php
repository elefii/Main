<?php
date_default_timezone_set('Europe/Madrid');

$fecha = new DateTime();
$timestamp = $fecha->getTimestamp(); // Para reutilizar

// Para obtener sufijo: st, nd, rd, th
function sufijoIngles($n) {
    if (!in_array(($n % 100), [11,12,13])) {
        switch ($n % 10) {
            case 1: return "st";
            case 2: return "nd";
            case 3: return "rd";
        }
    }
    return "th";
}

$dia = $fecha->format('j');
$sufijo = sufijoIngles($dia);
?>

<!DOCTYPE html>
<html lang="es">
<body>

<?php
echo $fecha->format("l") . "<br>";
echo $fecha->format("l d") . $sufijo . $fecha->format(" \of F Y h:i:s A") . "<br>";
echo $fecha->format("l, d") . " de " . $fecha->format("F") . $fecha->format(" \de Y h:i:s A") . "<br>";
echo $fecha->format("F j, Y, g:i a") . "<br>";
echo $fecha->format("m.d.y") . "<br>";
echo $fecha->format("j, n, Y") . "<br>";
echo $fecha->format("Ymd") . "<br>";
echo "it is the " . $dia . $sufijo . " day." . "<br>";
echo $fecha->format("D M j H:i:s T Y") . "<br>";
echo $fecha->format("H:i:s") . " " . $fecha->format("m") . " es mes<br>";
echo $fecha->format("H:i:s") . "<br>";
?>

</body>
</html>
