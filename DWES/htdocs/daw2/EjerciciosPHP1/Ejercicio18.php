<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 18</title>
</head>
<body>
    <h1>Ejercicio 18</h1>

    <?php

    function esPar($n) {
        return $n % 2 == 0;
    }

    function factorial($n) {
        $resultado = 1;

        for ($i = 1; $i <= $n; $i++) {
            $resultado = $resultado * $i;
        }

        return $resultado;
    }

    function esPrimo($n) {
        if ($n < 2) {
            return false;
        }

        for ($i = 2; $i < $n; $i++) {
            if ($n % $i == 0) {
                return false;
            }
        }

        return true;
    }

    echo "<ul>";
    echo "<li>¿8 es par? " . (esPar(8) ? "Sí" : "No") . "</li>";
    echo "<li>¿7 es par? " . (esPar(7) ? "Sí" : "No") . "</li>";
    echo "<li>Factorial de 5: " . factorial(5) . "</li>";
    echo "<li>Factorial de 3: " . factorial(3) . "</li>";
    echo "<li>¿7 es primo? " . (esPrimo(7) ? "Sí" : "No") . "</li>";
    echo "<li>¿10 es primo? " . (esPrimo(10) ? "Sí" : "No") . "</li>";
    echo "</ul>";

    ?>

</body>
</html>