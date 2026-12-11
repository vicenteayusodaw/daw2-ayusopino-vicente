<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 10</title>
</head>
<body>
    <h1>Ejercicio 10</h1>
    <p><strong>Bucle While</strong></p>
    <?php
        $suma = 0;
        $i = 1;
        while ($i <= 100) {
            $suma += $i;
            $i++;
        }
        echo "<p>La suma de todos los números enteros del 1 al 100 es: $suma</p>";
    ?>

    <p><strong>Bucle For</strong></p>
    <?php
        $sumaFor = 0;
        for ($j = 1; $j <= 100; $j++) {
            $sumaFor += $j;
        }
        echo "<p>La suma de todos los números enteros del 1 al 100 es: $sumaFor</p>";
    ?>
</body>
</html>