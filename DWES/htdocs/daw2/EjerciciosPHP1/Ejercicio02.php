<?php
    $nombre = "Vicente";
    $edad = 18;
    $altura = 1.86;
    $esEstudiante = true;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 02</title>
</head>
<body>
    <h1>Ejercicio 02</h1>

    <ul>
     <li>Nombre: <?= $nombre ?> de tipo <?= gettype($nombre) ?></li>
     <li>Edad: <?= $edad ?> de tipo <?= gettype($edad) ?></li>
     <li>Altura: <?= $altura ?> de tipo <?= gettype($altura) ?></li>
     <li>Es estudiante: <?= $esEstudiante ? 'Sí' : 'No' ?> de tipo <?= gettype($esEstudiante) ?></li>
    </ul>
</body>
</html>