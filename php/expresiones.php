<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php

$queue = ["orange","banana"];

array_unshift($queue, "apple", "raspberry");
echo '<pre>';
var_dump($queue);
echo '</pre>';



?>
</body>
</html>