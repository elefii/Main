<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <?php
			$coincidencias = array("c96ao", "c96ao@","c96a","c96ao");

            $coincidencias = preg_grep('{a-z}+{A-Z}+{^@}',$cadenas);
            print_r($coincidencias);

            
		?>
</body>
</html>