<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
			$cadenas = array(1=>"abc", "abcc","abccc","abcccc",5=> "Bélgica");

            $coincidencias = preg_grep('/abc{4}/',$cadenas);
            print_r($coincidencias);


		?>

</body>
</html>