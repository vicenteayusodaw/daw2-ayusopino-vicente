<?php
    $numero = 7;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 11</title>
</head>
<body>
    <h1>Ejercicio 11</h1>

    <?php
    echo "<p>Números pares desde 0 hasta $numero:</p>";
    for ($i = 0; $i <= $numero; $i++) {
        if ($i % 2 != 0) {
            continue; // Saltar los números impares
        }
        echo $i;
        if ($i < $numero - 1) {
            echo ", "; // Agregar coma si no es el último número
        }
    }

    ?>
</body>
</html>