<?php
    $cadena1 = "123";
    $cadena2 = "3.14";
    $cadena3 = "abc";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 04</title>
</head>
<body>
    <h1>Ejercicio 04</h1>
    <p>Cadena 1: <?= $cadena1 ?></p>
    <p>Cadena 2: <?= $cadena2 ?></p>
    <p>Cadena 3: <?= $cadena3 ?></p>

    
    <p> Conversion a entero y flotante de las cadenas:</p>
    
    <ul>    
        <li>Cadena 1: <?= $cadena1Int = (int)$cadena1 ?> (<?= var_dump($cadena1Int) ?>)</li>
        <li>Cadena 2: <?= $cadena2Float = (float)$cadena2 ?> (<?= var_dump($cadena2Float) ?>)</li>
        <li>Cadena 3: <?= $cadena3Float = (float)$cadena3 ?> (<?= var_dump($cadena3Float) ?>)</li>
    </ul> 

    Lo que ocurre con la cadena no numerica es que se convierte en 0 porque PHP no puede convertir una cadena no numérica a un número.
</body>
</html>