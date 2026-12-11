<?php
    $nota = 4;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 07</title>
</head>
<body>
    <h1>Ejercicio 07</h1>
    <p><strong>Primero con la estructura de control if-else:</strong></p>

    <p>La nota es: <?= $nota ?></p>
    <?php
        if ($nota < 5) {
            echo "<p> Insuficiente </p>";
        } else if ($nota == 5) {
            echo "<p> Suficiente </p>";
        } else if ($nota >= 6 && $nota <= 7) {
            echo "<p> Bien </p>";
        } else if ($nota > 7 && $nota < 9) {
            echo "<p> Notable </p>";
        } else if ($nota > 8 && $nota <= 10) {
            echo "<p> Sobresaliente </p>";
        } else {
            echo "<p> Nota no válida </p>";
        }
    ?>

    <p><strong>Ahora con la estructura de control switch:</strong></p>
    <p>La nota es: <?= $nota ?></p>

    <?php
        switch (true) {
            case ($nota < 5):
                echo "<p> Insuficiente </p>";
                break;
            case ($nota == 5):
                echo "<p> Suficiente </p>";
                break;
            case ($nota >= 6 && $nota <= 7):
                echo "<p> Bien </p>";
                break;
            case ($nota > 7 && $nota < 9):
                echo "<p> Notable </p>";
                break;
            case ($nota > 8 && $nota <= 10):
                echo "<p> Sobresaliente </p>";
                break;
            default:
                echo "<p> Nota no válida </p>";
        }
    ?>
</body>
</html>