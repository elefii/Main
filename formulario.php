<?php
    if(isset($_POST['aceptar'])){
        $cadena = $_POST['cadena'];
        echo $cadena;
    }
    $sexo = $_POST['sexo'];
echo $sexo;

$extras = $_POST['extras'];
foreach ($extras as $extra)
    echo "$extra<br>\n";
?>
