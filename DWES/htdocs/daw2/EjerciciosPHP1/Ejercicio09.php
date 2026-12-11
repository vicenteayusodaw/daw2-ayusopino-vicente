<?php
    $numero = 5;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 09</title>
</head>
<body>
    <h1>Ejercicio 09</h1>
    <p>Tabla de multiplicar del número <?php echo $numero; ?>:</p>
    <ul>
        <?php
            for ($i = 1; $i <= 10; $i++) {
                $resultado = $numero * $i;
                echo "<li>$numero x $i = $resultado</li>";
            }
        ?>
    </ul>
</body>
</html>