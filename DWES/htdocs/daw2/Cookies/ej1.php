<?php
$nombre = $_COOKIE['nombre'] ?? 'Ana';
$caducidad = time() + (60 * 60); // 1 hora


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1 -  Primera cookie: saludo persistente</title>
</head>
<body>
    <h1>Ejercicio 1 - Primera cookie: saludo persistente</h1>
    <p>Hola, <?= $nombre ?>. Bienvenido a nuestra página web.</p>
</body>
</html>