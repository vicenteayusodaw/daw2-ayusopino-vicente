<?php
    $primerNumero = 10;
    $segundoNumero = 3;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 03</title>
</head>
<body>
    <h1>Ejercicio 03</h1>
    <p>Primer número: <?= $primerNumero ?></p>
    <p>Segundo número: <?= $segundoNumero ?></p>

    <ul>
        <li>Suma: <?= $primerNumero + $segundoNumero ?></li>
        <li>Resta: <?= $primerNumero - $segundoNumero ?></li>
        <li>Multiplicación: <?= $primerNumero * $segundoNumero ?></li>
        <li>División: <?= $primerNumero / $segundoNumero ?></li>
        <li>Resto: <?= $primerNumero % $segundoNumero ?></li>
        <li>Potencia: <?= pow($primerNumero, $segundoNumero) ?></li>
    </ul>
    <p>¿El primer número es mayor que el segundo? <?= $primerNumero > $segundoNumero ? 'Sí' : 'No' ?></p>
</body>
</html>