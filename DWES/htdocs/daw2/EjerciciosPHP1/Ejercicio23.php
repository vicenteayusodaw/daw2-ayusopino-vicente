<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 23</title>
</head>
<body>
    <h1>Ejercicio 23</h1>

    <?php

    function factorial($n) {

        if ($n < 0) {
            throw new Exception("El número no puede ser negativo.");
        }

        if ($n > 20) {
            throw new Exception("El número no puede ser mayor que 20.");
        }

        if ($n == 0) {
            return 1;
        }

        return $n * factorial($n - 1);
    }

    try {

        echo "Factorial de 5: " . factorial(5);

    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }

    ?>

</body>
</html>