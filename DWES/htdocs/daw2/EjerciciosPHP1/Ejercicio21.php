<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 21</title>
</head>
<body>
    <h1>Ejercicio 21</h1>

    <?php

    function intercambiar(&$a, &$b) {
        $temporal = $a;
        $a = $b;
        $b = $temporal;
    }

    $a = 10;
    $b = 20;

    echo "Antes: a = " . $a . ", b = " . $b . "<br>";

    intercambiar($a, $b);

    echo "Después: a = " . $a . ", b = " . $b;

    ?>

</body>
</html>