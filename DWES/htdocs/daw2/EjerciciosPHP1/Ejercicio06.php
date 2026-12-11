<?php
    $numeroEntero = 124234; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 06</title>
</head>
<body>
    <h1>Ejercicio 06</h1>
<p>El número <?= $numeroEntero; ?> es <?= $numeroEntero % 2 == 0 ? 'par' : 'impar'; ?></p>
</body>
</html>