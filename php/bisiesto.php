<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    //$nuevaFecha = new DateTime('2011-01-25');
    //$nuevaFecha->add(new DateInterval('P10D')); //PERIOD 10 DAYS
    //echo "\n".$nuevaFecha->format('Y-m-d'); //Esto imprime 2011-02-04

    //Probando año bisiesto
    //$nuevaFecha = new DateTime("2012-02-28");
    //$nuevaFecha->modify("+1 day");
    //echo "\n". $nuevaFecha->format("Y-m-d"); //imprime 2012-02-29
    //Probando cambio de año
    //$nuevaFecha = new DateTime("2011-01-05");
    //$nuevaFecha->modify("-10 day");
    //echo "\n". $nuevaFecha->format("Y-m-d"); //imprime 2010-12-26
    //$nuevaFecha->modify("-1 hour");
    //$nuevaFecha->modify("+10 minutes"); 

    $nuevaFecha = new DateTime('2011-01-25');
    $nuevaFecha->add(new DateInterval('P10D')); //PERIOD 10 DAYS
    echo "\n".$nuevaFecha->format('Y-m-d'); //Esto imprime 2011-02-04
    echo "<br>";//Espacio

    $nuevaFecha->sub(new DateInterval('P10D')); //PERIOD 10 DAYS
    echo "\n".$nuevaFecha->format('Y-m-d'); //Esto imprime 2011-02-04
    echo "<br>";//Espacio
    
    $fecha1 = new DateTime('2011-01-01');
    $fecha2 = new DateTime('2011-05-03');
    $intervalo = $fecha1->diff($fecha2);
    echo "\n" . $intervalo->format('%R%a días'); //Imprime 122 días %R es para el signo
    echo "<br>";//Espacio
    
?>
</body>
</html>