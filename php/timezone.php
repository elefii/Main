<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    date_default_timezone_set('America/Barbados');
    $nuevaFecha = new DateTime(); //Se genera objeto con la fecha actual
    echo $nuevaFecha->format("Y-m-d H:i:s"); // formato aceptado por date()
    $hoy = new DateTime('now');
    echo "\n". $hoy->format("Y-m-d H:i:s");
    $ayer = new DateTime('yesterday');
    echo "\n". $ayer->format("Y-m-d H:i:s");
    $maniana = new DateTime('tomorrow');
    echo "\n". $maniana->format("Y-m-d H:i:s");
?>
</body>
</html>